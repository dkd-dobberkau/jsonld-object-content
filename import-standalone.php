<?php

/**
 * Standalone Import Script for JSON-LD HTML Examples
 *
 * Run from TYPO3 root directory:
 *   php /path/to/import-standalone.php <parent-pid> <path-to-html-examples>
 *
 * Example:
 *   php import-standalone.php 1 /path/to/jsonld-object-content/html-examples
 *
 * Requirements:
 * - Must be run from TYPO3 project root (where vendor/ is)
 * - Backend user with admin rights must exist
 */

use TYPO3\CMS\Core\Core\Bootstrap;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;

// Configuration
$parentPid = (int)($argv[1] ?? 1);
$sourcePath = $argv[2] ?? __DIR__ . '/html-examples';

// TYPO3 Bootstrap
define('TYPO3_MODE', 'BE');
require __DIR__ . '/../../vendor/autoload.php'; // Adjust path if needed

Bootstrap::initializeBackendAuthentication();

// Validate source
if (!is_dir($sourcePath)) {
    die("Error: Source directory not found: $sourcePath\n");
}

$htmlFiles = glob($sourcePath . '/*.html');
if (empty($htmlFiles)) {
    die("Error: No HTML files found in: $sourcePath\n");
}

sort($htmlFiles);

echo "JSON-LD HTML Examples Import\n";
echo "============================\n";
echo "Parent PID: $parentPid\n";
echo "Source: $sourcePath\n";
echo "Files found: " . count($htmlFiles) . "\n\n";

// Create folder page
$folderData = [
    'pages' => [
        'NEW_folder' => [
            'pid' => $parentPid,
            'title' => 'JSON-LD Examples',
            'slug' => '/jsonld-examples',
            'doktype' => 1,
        ],
    ],
];

$dataHandler = GeneralUtility::makeInstance(DataHandler::class);
$dataHandler->start($folderData, []);
$dataHandler->process_datamap();

if (!empty($dataHandler->errorLog)) {
    die("Error creating folder: " . implode(', ', $dataHandler->errorLog) . "\n");
}

$folderUid = $dataHandler->substNEWwithIDs['NEW_folder'];
echo "Created folder page UID: $folderUid\n\n";

// Import files
$sorting = 0;
$imported = 0;

foreach ($htmlFiles as $file) {
    $sorting += 100;
    $filename = basename($file, '.html');
    $htmlContent = file_get_contents($file);

    // Title from filename
    $title = preg_replace('/^(\d+)-/', '$1 ', $filename);
    $title = ucwords(str_replace('-', ' ', $title));

    // Extract body and JSON-LD
    $bodyContent = extractBodyContent($htmlContent);
    $jsonLdScript = extractJsonLdScript($htmlContent);
    $fullContent = $jsonLdScript . "\n\n" . $bodyContent;

    // Create page
    $pageData = [
        'pages' => [
            'NEW_page' => [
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
        echo "Warning: Failed page for $filename\n";
        continue;
    }

    $pageUid = $dataHandler->substNEWwithIDs['NEW_page'];

    // Create content
    $contentData = [
        'tt_content' => [
            'NEW_content' => [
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
        echo "Warning: Failed content for $filename\n";
        continue;
    }

    $imported++;
    echo "Imported: $title (UID: $pageUid)\n";
}

echo "\nDone! Imported $imported of " . count($htmlFiles) . " examples.\n";

// Helper functions
function extractBodyContent(string $html): string
{
    if (preg_match('/<body[^>]*>(.*)<\/body>/is', $html, $matches)) {
        return trim($matches[1]);
    }
    return $html;
}

function extractJsonLdScript(string $html): string
{
    if (preg_match('/<script\s+type=["\']application\/ld\+json["\'][^>]*>.*?<\/script>/is', $html, $matches)) {
        return trim($matches[0]);
    }
    return '';
}
