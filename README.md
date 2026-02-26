# Schema.org JSON-LD Structured Data Patterns

Umfassende Sammlung von 42 JSON-LD Structured Data Mustern für verschiedene Anwendungsfälle -- mit TYPO3 Import-Tools.

## Inhalt

| Verzeichnis / Datei | Beschreibung |
|---|---|
| `jsonld-examples/` | 42 JSON-LD Snippets als einzelne `.json`-Dateien |
| `html-examples/` | Dieselben Beispiele als HTML mit eingebettetem `<script type="application/ld+json">` |
| `schema-org-jsonld-muster.md` | Vollständige Dokumentation aller Muster mit Erklärungen |
| `ImportJsonLdExamplesCommand.php` | TYPO3 CLI-Command zum Import der Beispiele als Seiten |
| `import-standalone.php` | Standalone-Import-Skript (ohne Extension-Kontext) |
| `typo3-import.sql` | SQL-Statements für direkten Datenbank-Import in TYPO3 |

## Kategorien

- Grundlegende Schemas (Organization, Person, Service, BreadcrumbList)
- Content & Publishing (Article, FAQPage, HowTo, VideoObject)
- Events & Webinare (Conference, Webinar, BroadcastEvent)
- Software & Open Source (SoftwareApplication, SoftwareSourceCode)
- NGO & Associations
- Bewertungen (Review, AggregateRating)
- Local Business (ProfessionalService)
- Projekt-Referenzen (CaseStudy, WebSite)
- E-Commerce (OnlineStore, Product, CollectionPage)
- Industrie & B2B (Corporation, TechnicalProduct, TechArticle)
- Energie & Utilities (EnergyProvider, EnergyProject)
- HR & Recruiting (JobPosting, Course)
- Podcast & Audio (PodcastSeries, PodcastEpisode)
- B2B Konfigurationsprodukte (Varianten, konfigurierbare Produkte)
- Spezielle Schemas (Dataset, DefinedTermSet, SpecialAnnouncement, Hreflang)
- Kombinierte Schemas (@graph)

## TYPO3 Import

```bash
# Via CLI-Command (in einer TYPO3 Extension)
vendor/bin/typo3 jsonld:import --parent-pid=1 --source=/path/to/html-examples

# Via SQL
mysql -u user -p typo3db < typo3-import.sql
```

## Validierung

JSON-LD Snippets können geprüft werden mit:

- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema.org Validator](https://validator.schema.org/)

## Lizenz

MIT
