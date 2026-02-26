-- TYPO3 Import: JSON-LD HTML Examples
-- Creates 42 pages with Text content elements
--
-- IMPORTANT: Adjust the parent page UID (pid) before importing!
-- Default: pid=1 (root page) - change to your actual parent page UID
--
-- Usage: Import via phpMyAdmin, Adminer, or mysql CLI
-- After import: Clear TYPO3 caches

SET @parent_pid = 1;  -- Change this to your parent page UID
SET @timestamp = UNIX_TIMESTAMP();

-- ============================================
-- PAGES
-- ============================================

INSERT INTO `pages` (`pid`, `tstamp`, `crdate`, `title`, `slug`, `doktype`, `sorting`) VALUES
(@parent_pid, @timestamp, @timestamp, 'JSON-LD Examples', '/jsonld-examples', 1, 256);

SET @folder_uid = LAST_INSERT_ID();

INSERT INTO `pages` (`pid`, `tstamp`, `crdate`, `title`, `slug`, `doktype`, `sorting`) VALUES
(@folder_uid, @timestamp, @timestamp, '01 Organization', '/jsonld-examples/01-organization', 1, 100),
(@folder_uid, @timestamp, @timestamp, '02 Person', '/jsonld-examples/02-person', 1, 200),
(@folder_uid, @timestamp, @timestamp, '03 Service', '/jsonld-examples/03-service', 1, 300),
(@folder_uid, @timestamp, @timestamp, '04 BreadcrumbList', '/jsonld-examples/04-breadcrumblist', 1, 400),
(@folder_uid, @timestamp, @timestamp, '05 Article', '/jsonld-examples/05-article', 1, 500),
(@folder_uid, @timestamp, @timestamp, '06 FAQPage', '/jsonld-examples/06-faqpage', 1, 600),
(@folder_uid, @timestamp, @timestamp, '07 HowTo', '/jsonld-examples/07-howto', 1, 700),
(@folder_uid, @timestamp, @timestamp, '08 VideoObject', '/jsonld-examples/08-videoobject', 1, 800),
(@folder_uid, @timestamp, @timestamp, '09 Speakable WebPage', '/jsonld-examples/09-speakable-webpage', 1, 900),
(@folder_uid, @timestamp, @timestamp, '10 Event Conference', '/jsonld-examples/10-event-conference', 1, 1000),
(@folder_uid, @timestamp, @timestamp, '11 Event Webinar', '/jsonld-examples/11-event-webinar', 1, 1100),
(@folder_uid, @timestamp, @timestamp, '12 BroadcastEvent', '/jsonld-examples/12-broadcastevent', 1, 1200),
(@folder_uid, @timestamp, @timestamp, '13 SoftwareApplication', '/jsonld-examples/13-softwareapplication', 1, 1300),
(@folder_uid, @timestamp, @timestamp, '14 SoftwareSourceCode', '/jsonld-examples/14-softwaresourcecode', 1, 1400),
(@folder_uid, @timestamp, @timestamp, '15 NGO', '/jsonld-examples/15-ngo', 1, 1500),
(@folder_uid, @timestamp, @timestamp, '16 Organization Governance', '/jsonld-examples/16-organization-governance', 1, 1600),
(@folder_uid, @timestamp, @timestamp, '17 Review', '/jsonld-examples/17-review', 1, 1700),
(@folder_uid, @timestamp, @timestamp, '18 AggregateRating', '/jsonld-examples/18-aggregaterating', 1, 1800),
(@folder_uid, @timestamp, @timestamp, '19 Service with Reviews', '/jsonld-examples/19-service-with-reviews', 1, 1900),
(@folder_uid, @timestamp, @timestamp, '20 ProfessionalService', '/jsonld-examples/20-professionalservice', 1, 2000),
(@folder_uid, @timestamp, @timestamp, '21 WebSite Reference', '/jsonld-examples/21-website-reference', 1, 2100),
(@folder_uid, @timestamp, @timestamp, '22 Case Study Article', '/jsonld-examples/22-casestudy-article', 1, 2200),
(@folder_uid, @timestamp, @timestamp, '23 OnlineStore', '/jsonld-examples/23-onlinestore', 1, 2300),
(@folder_uid, @timestamp, @timestamp, '24 Product Detailed', '/jsonld-examples/24-product-detailed', 1, 2400),
(@folder_uid, @timestamp, @timestamp, '25 CollectionPage', '/jsonld-examples/25-collectionpage', 1, 2500),
(@folder_uid, @timestamp, @timestamp, '26 Corporation', '/jsonld-examples/26-corporation', 1, 2600),
(@folder_uid, @timestamp, @timestamp, '27 Technical Product', '/jsonld-examples/27-technical-product', 1, 2700),
(@folder_uid, @timestamp, @timestamp, '28 TechArticle', '/jsonld-examples/28-techarticle', 1, 2800),
(@folder_uid, @timestamp, @timestamp, '29 EnergyProvider Corporation', '/jsonld-examples/29-energyprovider-corporation', 1, 2900),
(@folder_uid, @timestamp, @timestamp, '30 Energy Project Place', '/jsonld-examples/30-energy-project-place', 1, 3000),
(@folder_uid, @timestamp, @timestamp, '31 JobPosting', '/jsonld-examples/31-jobposting', 1, 3100),
(@folder_uid, @timestamp, @timestamp, '32 Course', '/jsonld-examples/32-course', 1, 3200),
(@folder_uid, @timestamp, @timestamp, '33 PodcastSeries', '/jsonld-examples/33-podcastseries', 1, 3300),
(@folder_uid, @timestamp, @timestamp, '34 PodcastEpisode', '/jsonld-examples/34-podcastepisode', 1, 3400),
(@folder_uid, @timestamp, @timestamp, '35 Product with Variants', '/jsonld-examples/35-product-with-variants', 1, 3500),
(@folder_uid, @timestamp, @timestamp, '36 Configurable Product', '/jsonld-examples/36-configurable-product', 1, 3600),
(@folder_uid, @timestamp, @timestamp, '37 IndividualProduct', '/jsonld-examples/37-individualproduct', 1, 3700),
(@folder_uid, @timestamp, @timestamp, '38 Dataset', '/jsonld-examples/38-dataset', 1, 3800),
(@folder_uid, @timestamp, @timestamp, '39 DefinedTermSet', '/jsonld-examples/39-definedtermset', 1, 3900),
(@folder_uid, @timestamp, @timestamp, '40 SpecialAnnouncement', '/jsonld-examples/40-specialannouncement', 1, 4000),
(@folder_uid, @timestamp, @timestamp, '41 Multisite hreflang', '/jsonld-examples/41-multisite-hreflang', 1, 4100),
(@folder_uid, @timestamp, @timestamp, '42 Graph Combined', '/jsonld-examples/42-graph-combined', 1, 4200);
