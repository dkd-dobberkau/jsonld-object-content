<?php

declare(strict_types=1);

/**
 * TYPO3 CLI Command to import JSON-LD HTML examples as pages with Text content elements
 *
 * Usage:
 * 1. Place this file in your extension: Classes/Command/ImportJsonLdExamplesCommand.php
 * 2. Register in Services.yaml (see below)
 * 3. Run: vendor/bin/typo3 jsonld:import --parent-pid=1 --source=/path/to/html-examples
 *
 * Services.yaml registration:
 *   YourVendor\YourExtension\Command\ImportJsonLdExamplesCommand:
 *     tags:
 *       - name: 'console.command'
 *         command: 'jsonld:import'
 *         description: 'Import JSON-LD HTML examples as TYPO3 pages'
 */

namespace YourVendor\YourExtension\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class ImportJsonLdExamplesCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->setDescription('Import JSON-LD HTML examples as TYPO3 pages with Text content elements')
            ->addOption(
                'parent-pid',
                'p',
                InputOption::VALUE_REQUIRED,
                'Parent page UID where examples should be created',
                1
            )
            ->addOption(
                'source',
                's',
                InputOption::VALUE_REQUIRED,
                'Path to html-examples folder',
                ''
            )
            ->addOption(
                'dry-run',
                null,
                InputOption::VALUE_NONE,
                'Only show what would be imported without creating records'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $parentPid = (int)$input->getOption('parent-pid');
        $sourcePath = $input->getOption('source');
        $dryRun = $input->getOption('dry-run');

        if (empty($sourcePath)) {
            $io->error('Please specify --source path to html-examples folder');
            return Command::FAILURE;
        }

        if (!is_dir($sourcePath)) {
            $io->error('Source directory does not exist: ' . $sourcePath);
            return Command::FAILURE;
        }

        $htmlFiles = glob($sourcePath . '/*.html');
        if (empty($htmlFiles)) {
            $io->error('No HTML files found in: ' . $sourcePath);
            return Command::FAILURE;
        }

        sort($htmlFiles);

        $io->title('JSON-LD HTML Examples Import');
        $io->text(sprintf('Found %d HTML files to import', count($htmlFiles)));
        $io->text(sprintf('Parent page UID: %d', $parentPid));

        if ($dryRun) {
            $io->warning('DRY RUN - No records will be created');
            foreach ($htmlFiles as $file) {
                $io->text('Would import: ' . basename($file));
            }
            return Command::SUCCESS;
        }

        // Create folder page for all examples
        $folderData = [
            'pages' => [
                'NEW_folder' => [
                    'pid' => $parentPid,
                    'title' => 'JSON-LD Examples',
                    'slug' => '/jsonld-examples',
                    'doktype' => 1, // Standard page
                ],
            ],
        ];

        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start($folderData, []);
        $dataHandler->process_datamap();

        if (!empty($dataHandler->errorLog)) {
            $io->error('Failed to create folder page: ' . implode(', ', $dataHandler->errorLog));
            return Command::FAILURE;
        }

        $folderUid = $dataHandler->substNEWwithIDs['NEW_folder'];
        $io->success(sprintf('Created folder page "JSON-LD Examples" with UID %d', $folderUid));

        // Import each HTML file
        $imported = 0;
        $sorting = 0;

        foreach ($htmlFiles as $file) {
            $sorting += 100;
            $filename = basename($file, '.html');
            $htmlContent = file_get_contents($file);

            // Extract title from filename (e.g., "01-organization" -> "01 Organization")
            $title = preg_replace('/^(\d+)-/', '$1 ', $filename);
            $title = ucwords(str_replace('-', ' ', $title));

            // Extract body content (everything inside <body>...</body>)
            $bodyContent = $this->extractBodyContent($htmlContent);

            // Extract JSON-LD script for reference
            $jsonLdScript = $this->extractJsonLdScript($htmlContent);

            // Combine: JSON-LD script + body content
            $fullContent = $jsonLdScript . "\n\n" . $bodyContent;

            // Create page
            $pageData = [
                'pages' => [
                    'NEW_page_' . $filename => [
                        'pid' => $folderUid,
                        'title' => $title,
                        'slug' => '/jsonld-examples/' . $filename,
                        'doktype' => 1,
                        'sorting' => $sorting,
                    ],
                ],
            ];

            $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
            $dataHandler->start($pageData, []);
            $dataHandler->process_datamap();

            if (!empty($dataHandler->errorLog)) {
                $io->warning(sprintf('Failed to create page for %s: %s', $filename, implode(', ', $dataHandler->errorLog)));
                continue;
            }

            $pageUid = $dataHandler->substNEWwithIDs['NEW_page_' . $filename];

            // Create text content element
            $contentData = [
                'tt_content' => [
                    'NEW_content_' . $filename => [
                        'pid' => $pageUid,
                        'CType' => 'text',
                        'header' => $title,
                        'bodytext' => $fullContent,
                        'sorting' => 256,
                    ],
                ],
            ];

            $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
            $dataHandler->start($contentData, []);
            $dataHandler->process_datamap();

            if (!empty($dataHandler->errorLog)) {
                $io->warning(sprintf('Failed to create content for %s: %s', $filename, implode(', ', $dataHandler->errorLog)));
                continue;
            }

            $imported++;
            $io->text(sprintf('Imported: %s (Page UID: %d)', $title, $pageUid));
        }

        $io->success(sprintf('Successfully imported %d of %d examples', $imported, count($htmlFiles)));

        return Command::SUCCESS;
    }

    /**
     * Extract content between <body> and </body> tags
     */
    private function extractBodyContent(string $html): string
    {
        if (preg_match('/<body[^>]*>(.*)<\/body>/is', $html, $matches)) {
            return trim($matches[1]);
        }
        return $html;
    }

    /**
     * Extract JSON-LD script tag
     */
    private function extractJsonLdScript(string $html): string
    {
        if (preg_match('/<script\s+type=["\']application\/ld\+json["\'][^>]*>.*?<\/script>/is', $html, $matches)) {
            return trim($matches[0]);
        }
        return '';
    }
}
