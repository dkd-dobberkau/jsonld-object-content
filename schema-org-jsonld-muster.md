# Schema.org JSON-LD Content-Muster

Umfassende Sammlung von JSON-LD Structured Data Mustern für verschiedene Anwendungsfälle.

---

## Inhaltsverzeichnis

1. [Grundlegende Schemas](#1-grundlegende-schemas)
2. [Content & Publishing](#2-content--publishing)
3. [Events & Webinare](#3-events--webinare)
4. [Software & Open Source](#4-software--open-source)
5. [NGO & Associations](#5-ngo--associations)
6. [Bewertungen](#6-bewertungen)
7. [Local Business](#7-local-business)
8. [Projekt-Referenzen](#8-projekt-referenzen)
9. [E-Commerce](#9-e-commerce)
10. [Industrie & B2B](#10-industrie--b2b)
11. [Energie & Utilities](#11-energie--utilities)
12. [HR & Recruiting](#12-hr--recruiting)
13. [Podcast & Audio](#13-podcast--audio)
14. [B2B Konfigurationsprodukte](#14-b2b-konfigurationsprodukte)
15. [Spezielle Schemas](#15-spezielle-schemas)
16. [Kombinierte Schemas](#16-kombinierte-schemas)
17. [Validierung & Best Practices](#17-validierung--best-practices)

---

## 1. Grundlegende Schemas

### Organization

```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "dkd Internet Service GmbH",
  "url": "https://www.dkd.de",
  "logo": "https://www.dkd.de/logo.png",
  "description": "TYPO3- und Shopware-Agentur für Enterprise Web Solutions",
  "foundingDate": "1999",
  "founder": {
    "@type": "Person",
    "name": "Olivier Dobberkau"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kaiserstraße 73",
    "addressLocality": "Frankfurt am Main",
    "postalCode": "60329",
    "addressCountry": "DE"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+49-69-123456",
    "contactType": "customer service",
    "availableLanguage": ["German", "English"]
  },
  "sameAs": [
    "https://www.linkedin.com/company/dkd",
    "https://github.com/dkd"
  ],
  "numberOfEmployees": {
    "@type": "QuantitativeValue",
    "value": 51
  }
}
```

### Person

```json
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Olivier Dobberkau",
  "jobTitle": "CEO & Founder",
  "worksFor": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "url": "https://www.dkd.de/team/olivier-dobberkau",
  "sameAs": [
    "https://www.linkedin.com/in/olivierdobberkau",
    "https://medium.com/@olivierdobberkau"
  ],
  "knowsAbout": ["TYPO3", "Apache Solr", "Enterprise CMS", "Vector Search"]
}
```

### Service

```json
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "TYPO3 Enterprise Development",
  "provider": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "description": "Entwicklung und Betreuung von Enterprise TYPO3-Lösungen mit Solr-Integration",
  "serviceType": "Web Development",
  "areaServed": {
    "@type": "Country",
    "name": "Germany"
  },
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "TYPO3 Services",
    "itemListElement": [
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "TYPO3 Hosting"
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "Solr Search Integration"
        }
      }
    ]
  }
}
```

### BreadcrumbList

```json
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.dkd.de"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Leistungen",
      "item": "https://www.dkd.de/leistungen"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "TYPO3 Development",
      "item": "https://www.dkd.de/leistungen/typo3"
    }
  ]
}
```

---

## 2. Content & Publishing

### Article / BlogPosting

```json
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Vector Search mit Apache Solr: Semantic Search für TYPO3",
  "author": {
    "@type": "Person",
    "name": "Olivier Dobberkau"
  },
  "publisher": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.dkd.de/logo.png"
    }
  },
  "datePublished": "2025-10-15",
  "dateModified": "2025-10-20",
  "image": "https://www.dkd.de/blog/vector-search-header.jpg",
  "description": "Wie semantische Vektorsuche die Enterprise-Suche revolutioniert",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://www.dkd.de/blog/vector-search-solr"
  }
}
```

### FAQPage

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Was ist TYPO3?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "TYPO3 ist ein Enterprise Content Management System, das besonders für komplexe, mehrsprachige Websites geeignet ist."
      }
    },
    {
      "@type": "Question",
      "name": "Wie funktioniert die Solr-Integration?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Die EXT:solr Extension verbindet TYPO3 mit Apache Solr und ermöglicht leistungsfähige Volltextsuche inklusive Facettierung und neuerdings auch Vektorsuche."
      }
    }
  ]
}
```

### HowTo

```json
{
  "@context": "https://schema.org",
  "@type": "HowTo",
  "name": "Solr Vektorsuche in TYPO3 einrichten",
  "description": "Schritt-für-Schritt Anleitung zur Integration von semantischer Vektorsuche in TYPO3 mit Apache Solr",
  "image": "https://www.dkd.de/tutorials/solr-vector/header.jpg",
  "totalTime": "PT45M",
  "estimatedCost": {
    "@type": "MonetaryAmount",
    "currency": "EUR",
    "value": "0"
  },
  "tool": [
    {"@type": "HowToTool", "name": "TYPO3 v12+"},
    {"@type": "HowToTool", "name": "Apache Solr 9.x"},
    {"@type": "HowToTool", "name": "EXT:solr 12.x"}
  ],
  "step": [
    {
      "@type": "HowToStep",
      "name": "Solr Schema erweitern",
      "text": "Fügen Sie das DenseVectorField für Embeddings zum Schema hinzu",
      "url": "https://www.dkd.de/tutorials/solr-vector#schema",
      "image": "https://www.dkd.de/tutorials/solr-vector/step1.jpg"
    },
    {
      "@type": "HowToStep",
      "name": "Embedding-Service konfigurieren",
      "text": "Verbinden Sie einen Embedding-Provider wie OpenAI oder lokale Modelle",
      "url": "https://www.dkd.de/tutorials/solr-vector#embeddings"
    },
    {
      "@type": "HowToStep",
      "name": "TYPO3 Extension konfigurieren",
      "text": "Aktivieren Sie die Vektorsuche in der EXT:solr Konfiguration",
      "url": "https://www.dkd.de/tutorials/solr-vector#typo3-config"
    }
  ]
}
```

### VideoObject

```json
{
  "@context": "https://schema.org",
  "@type": "VideoObject",
  "name": "Pimp my Solr Search - Chatting with the new Solr vector database",
  "description": "Opening Keynote der T3CON25 über semantische Vektorsuche mit Apache Solr",
  "thumbnailUrl": "https://www.dkd.de/videos/t3con25-solr-thumb.jpg",
  "uploadDate": "2025-11-05",
  "duration": "PT45M",
  "contentUrl": "https://www.youtube.com/watch?v=xyz123",
  "embedUrl": "https://www.youtube.com/embed/xyz123",
  "author": {
    "@type": "Person",
    "name": "Olivier Dobberkau"
  },
  "publisher": {
    "@type": "Organization",
    "name": "TYPO3 Association"
  },
  "inLanguage": "en",
  "keywords": ["TYPO3", "Solr", "Vector Search", "Semantic Search", "AI"],
  "interactionStatistic": {
    "@type": "InteractionCounter",
    "interactionType": "https://schema.org/WatchAction",
    "userInteractionCount": 1250
  }
}
```

### Speakable (Voice Search)

```json
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "dkd - TYPO3 Agentur Frankfurt",
  "speakable": {
    "@type": "SpeakableSpecification",
    "cssSelector": [".company-intro", ".services-summary"]
  },
  "url": "https://www.dkd.de"
}
```

---

## 3. Events & Webinare

### Event (Konferenz)

```json
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "T3CON25 - TYPO3 Conference",
  "startDate": "2025-11-04T09:00:00+01:00",
  "endDate": "2025-11-06T18:00:00+01:00",
  "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
  "eventStatus": "https://schema.org/EventScheduled",
  "location": {
    "@type": "Place",
    "name": "CCD Congress Center Düsseldorf",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Düsseldorf",
      "addressCountry": "DE"
    }
  },
  "performer": {
    "@type": "Person",
    "name": "Olivier Dobberkau"
  },
  "organizer": {
    "@type": "Organization",
    "name": "TYPO3 Association"
  },
  "description": "Die jährliche TYPO3-Konferenz mit Fokus auf Enterprise CMS"
}
```

### Webinar (Online Event)

```json
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "TYPO3 Solr Deep Dive: Vector Search in der Praxis",
  "description": "Live-Webinar zur praktischen Implementierung von Vektorsuche",
  "startDate": "2025-12-05T14:00:00+01:00",
  "endDate": "2025-12-05T15:30:00+01:00",
  "eventStatus": "https://schema.org/EventScheduled",
  "eventAttendanceMode": "https://schema.org/OnlineEventAttendanceMode",
  "location": {
    "@type": "VirtualLocation",
    "url": "https://www.dkd.de/webinare/solr-vector-deep-dive"
  },
  "image": "https://www.dkd.de/webinare/solr-vector-cover.jpg",
  "performer": {
    "@type": "Person",
    "name": "Olivier Dobberkau"
  },
  "organizer": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH",
    "url": "https://www.dkd.de"
  },
  "offers": {
    "@type": "Offer",
    "price": 0,
    "priceCurrency": "EUR",
    "availability": "https://schema.org/InStock",
    "validFrom": "2025-11-01",
    "url": "https://www.dkd.de/webinare/solr-vector-deep-dive/anmeldung"
  },
  "maximumAttendeeCapacity": 500,
  "remainingAttendeeCapacity": 234,
  "inLanguage": "de",
  "isAccessibleForFree": true,
  "audience": {
    "@type": "Audience",
    "audienceType": "TYPO3 Developers, Technical Project Managers"
  },
  "subEvent": {
    "@type": "Event",
    "name": "Q&A Session",
    "startDate": "2025-12-05T15:00:00+01:00"
  }
}
```

### BroadcastEvent (Aufzeichnung)

```json
{
  "@context": "https://schema.org",
  "@type": "BroadcastEvent",
  "name": "TYPO3 Solr Deep Dive: Vector Search (Aufzeichnung)",
  "description": "Aufzeichnung des Live-Webinars zur Vektorsuche-Implementierung",
  "videoFormat": "HD",
  "isLiveBroadcast": false,
  "startDate": "2025-12-05T14:00:00+01:00",
  "endDate": "2025-12-05T15:30:00+01:00",
  "publishedOn": {
    "@type": "BroadcastService",
    "name": "dkd Webinar Platform",
    "url": "https://www.dkd.de/webinare"
  },
  "workPerformed": {
    "@type": "VideoObject",
    "name": "TYPO3 Solr Deep Dive: Vector Search",
    "description": "Komplette Aufzeichnung inkl. Live-Demo und Q&A",
    "thumbnailUrl": "https://www.dkd.de/webinare/solr-vector-thumb.jpg",
    "uploadDate": "2025-12-06",
    "duration": "PT90M",
    "contentUrl": "https://www.dkd.de/webinare/recordings/solr-vector.mp4",
    "embedUrl": "https://www.dkd.de/embed/solr-vector",
    "author": {
      "@type": "Person",
      "name": "Olivier Dobberkau"
    }
  }
}
```

---

## 4. Software & Open Source

### SoftwareApplication

```json
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "EXT:solr",
  "applicationCategory": "CMS Extension",
  "operatingSystem": "TYPO3 CMS",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "EUR"
  },
  "author": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "softwareVersion": "12.0",
  "description": "Apache Solr Integration für TYPO3 mit Vektorsuche-Unterstützung",
  "downloadUrl": "https://extensions.typo3.org/extension/solr",
  "releaseNotes": "https://github.com/TYPO3-Solr/ext-solr/releases",
  "screenshot": "https://www.typo3-solr.com/screenshots/search-results.png",
  "featureList": [
    "Faceted Search",
    "Auto-Suggest",
    "Synonyms",
    "Stopwords",
    "Highlighting",
    "Vector Search",
    "Semantic Search"
  ],
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": 4.9,
    "ratingCount": 187,
    "bestRating": 5
  }
}
```

### SoftwareSourceCode

```json
{
  "@context": "https://schema.org",
  "@type": "SoftwareSourceCode",
  "@id": "https://github.com/TYPO3-Solr/ext-solr#project",
  "name": "EXT:solr - Apache Solr for TYPO3",
  "alternateName": "ext-solr",
  "description": "Enterprise search extension that integrates Apache Solr with TYPO3 CMS",
  "url": "https://www.typo3-solr.com",
  "codeRepository": "https://github.com/TYPO3-Solr/ext-solr",
  "programmingLanguage": ["PHP", "JavaScript", "TypeScript"],
  "runtimePlatform": "TYPO3 CMS",
  "license": "https://opensource.org/licenses/GPL-3.0",
  "version": "12.0.0",
  "dateCreated": "2009-01-01",
  "dateModified": "2025-10-15",
  "maintainer": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH",
    "url": "https://www.dkd.de"
  },
  "author": [
    {"@type": "Person", "name": "Ingo Renner"},
    {"@type": "Person", "name": "Timo Hund"}
  ],
  "sponsor": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "keywords": ["TYPO3", "Solr", "Search", "Faceted Search", "Vector Search"],
  "downloadUrl": "https://extensions.typo3.org/extension/solr",
  "installUrl": "https://packagist.org/packages/apache-solr-for-typo3/solr",
  "softwareRequirements": "TYPO3 12.4+, PHP 8.1+, Apache Solr 9.x",
  "operatingSystem": "Linux, macOS, Windows",
  "applicationCategory": "CMS Extension",
  "offers": {
    "@type": "Offer",
    "price": 0,
    "priceCurrency": "EUR"
  },
  "interactionStatistic": [
    {
      "@type": "InteractionCounter",
      "interactionType": "https://schema.org/DownloadAction",
      "userInteractionCount": 450000
    }
  ]
}
```

---

## 5. NGO & Associations

### NGO (Non-Profit)

```json
{
  "@context": "https://schema.org",
  "@type": "NGO",
  "@id": "https://typo3.org#association",
  "name": "TYPO3 Association",
  "alternateName": "TYPO3 GmbH",
  "description": "The TYPO3 Association supports the development and promotion of TYPO3 CMS",
  "url": "https://typo3.org",
  "logo": "https://typo3.org/fileadmin/t3o_common_storage/images/typo3-logo.svg",
  "foundingDate": "2004",
  "foundingLocation": {
    "@type": "Place",
    "name": "Switzerland"
  },
  "legalName": "TYPO3 Association",
  "nonprofitStatus": "https://schema.org/Nonprofit501c3",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Baar",
    "addressCountry": "CH"
  },
  "member": {
    "@type": "OrganizationRole",
    "member": {
      "@type": "Person",
      "name": "Olivier Dobberkau"
    },
    "roleName": "President",
    "startDate": "2023"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Worldwide"
  },
  "sameAs": [
    "https://twitter.com/typo3",
    "https://github.com/typo3",
    "https://www.linkedin.com/company/typo3-association"
  ],
  "knowsAbout": ["Open Source", "Content Management", "Web Development"]
}
```

### Organization mit Governance

```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "https://typo3.org#association",
  "name": "TYPO3 Association",
  "subOrganization": [
    {
      "@type": "Organization",
      "name": "TYPO3 Core Team",
      "description": "Responsible for TYPO3 CMS core development"
    },
    {
      "@type": "Organization",
      "name": "TYPO3 Community",
      "description": "Global community of developers, agencies, and users"
    }
  ],
  "member": [
    {
      "@type": "OrganizationRole",
      "member": {
        "@type": "Person",
        "name": "Olivier Dobberkau",
        "affiliation": {
          "@type": "Organization",
          "name": "dkd Internet Service GmbH"
        }
      },
      "roleName": "President",
      "startDate": "2023"
    }
  ],
  "event": {
    "@type": "Event",
    "name": "T3CON - TYPO3 Conference",
    "eventSchedule": {
      "@type": "Schedule",
      "repeatFrequency": "P1Y",
      "byMonth": 11
    }
  }
}
```

---

## 6. Bewertungen

### Review

```json
{
  "@context": "https://schema.org",
  "@type": "Review",
  "itemReviewed": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "author": {
    "@type": "Person",
    "name": "Thomas Müller",
    "jobTitle": "Head of Digital",
    "worksFor": {
      "@type": "Organization",
      "name": "Bitburger Braugruppe"
    }
  },
  "datePublished": "2025-08-12",
  "reviewBody": "Die Zusammenarbeit mit dkd war hervorragend. Das Team hat unsere komplexen Anforderungen perfekt umgesetzt.",
  "reviewRating": {
    "@type": "Rating",
    "ratingValue": 5,
    "bestRating": 5
  }
}
```

### AggregateRating

```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "dkd Internet Service GmbH",
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": 4.8,
    "reviewCount": 47,
    "bestRating": 5,
    "worstRating": 1
  }
}
```

### Service mit Bewertungen

```json
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "TYPO3 Managed Hosting",
  "provider": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": 4.9,
    "reviewCount": 23,
    "bestRating": 5
  },
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Organization",
        "name": "ACO Group"
      },
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": 5
      },
      "reviewBody": "Zuverlässiges Hosting mit exzellentem Support."
    }
  ]
}
```

---

## 7. Local Business

### ProfessionalService

```json
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "name": "dkd Internet Service GmbH",
  "image": "https://www.dkd.de/images/office-frankfurt.jpg",
  "url": "https://www.dkd.de",
  "telephone": "+49-69-247552-0",
  "email": "info@dkd.de",
  "priceRange": "€€€",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kaiserstraße 73",
    "addressLocality": "Frankfurt am Main",
    "postalCode": "60329",
    "addressRegion": "Hessen",
    "addressCountry": "DE"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 50.1109,
    "longitude": 8.6821
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      "opens": "09:00",
      "closes": "18:00"
    }
  ],
  "areaServed": [
    {"@type": "Country", "name": "Germany"},
    {"@type": "Country", "name": "Austria"},
    {"@type": "Country", "name": "Switzerland"}
  ],
  "knowsAbout": ["TYPO3", "Shopware", "Apache Solr", "Enterprise CMS"],
  "slogan": "Wir machen Websites erfolgreich",
  "foundingDate": "1999",
  "numberOfEmployees": {
    "@type": "QuantitativeValue",
    "value": 51
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": 4.8,
    "reviewCount": 47
  },
  "hasMap": "https://www.google.com/maps?cid=123456789",
  "paymentAccepted": ["Bank Transfer", "Credit Card"],
  "currenciesAccepted": "EUR",
  "sameAs": [
    "https://www.linkedin.com/company/dkd-internet-service-gmbh",
    "https://github.com/dkd"
  ]
}
```

---

## 8. Projekt-Referenzen

### WebSite als Referenz

```json
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "BayWa r.e. Corporate Website",
  "url": "https://www.baywa-re.com",
  "description": "Mehrsprachige Enterprise-Website mit TYPO3 und Solr-Suche",
  "inLanguage": ["de", "en", "es", "it", "fr"],
  "datePublished": "2024-03-15",
  "creator": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH",
    "url": "https://www.dkd.de"
  },
  "about": {
    "@type": "Organization",
    "name": "BayWa r.e."
  },
  "keywords": ["TYPO3", "Multisite", "Solr", "Enterprise CMS"],
  "genre": "Corporate Website"
}
```

### Case Study als Article

```json
{
  "@context": "https://schema.org",
  "@type": "Article",
  "@id": "https://www.dkd.de/referenzen/baywa-re",
  "articleSection": "Case Study",
  "headline": "BayWa r.e.: Globale Energiewende digital begleiten",
  "description": "Wie wir eine mehrsprachige Enterprise-Plattform mit 40+ Länderseiten realisiert haben",
  "author": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "about": {
    "@type": "WebSite",
    "name": "BayWa r.e. Corporate Website",
    "url": "https://www.baywa-re.com"
  },
  "datePublished": "2024-06-01",
  "image": "https://www.dkd.de/referenzen/baywa-re/hero.jpg"
}
```

---

## 9. E-Commerce

### OnlineStore

```json
{
  "@context": "https://schema.org",
  "@type": "OnlineStore",
  "name": "Bitburger Fanshop",
  "url": "https://shop.bitburger.de",
  "description": "Offizieller Merchandise-Shop der Bitburger Braugruppe",
  "logo": "https://shop.bitburger.de/logo.png",
  "image": "https://shop.bitburger.de/storefront.jpg",
  "priceRange": "€ - €€€",
  "currenciesAccepted": "EUR",
  "paymentAccepted": ["Credit Card", "PayPal", "Klarna", "SEPA"],
  "shippingDetails": {
    "@type": "OfferShippingDetails",
    "shippingRate": {
      "@type": "MonetaryAmount",
      "value": 4.95,
      "currency": "EUR"
    },
    "shippingDestination": {
      "@type": "DefinedRegion",
      "addressCountry": ["DE", "AT", "CH"]
    },
    "deliveryTime": {
      "@type": "ShippingDeliveryTime",
      "handlingTime": {
        "@type": "QuantitativeValue",
        "minValue": 1,
        "maxValue": 2,
        "unitCode": "d"
      },
      "transitTime": {
        "@type": "QuantitativeValue",
        "minValue": 2,
        "maxValue": 4,
        "unitCode": "d"
      }
    }
  },
  "hasMerchantReturnPolicy": {
    "@type": "MerchantReturnPolicy",
    "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
    "merchantReturnDays": 30,
    "returnMethod": "https://schema.org/ReturnByMail",
    "returnFees": "https://schema.org/FreeReturn"
  },
  "creator": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  }
}
```

### Product mit Details

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Bitburger Retro Bierglas Set",
  "image": [
    "https://shop.bitburger.de/media/bierglas-set-1.jpg",
    "https://shop.bitburger.de/media/bierglas-set-2.jpg"
  ],
  "description": "Nostalgisches 6er-Set original Bitburger Biergläser im Retro-Design",
  "sku": "BIT-GLAS-RETRO-6",
  "gtin13": "4012345678901",
  "brand": {
    "@type": "Brand",
    "name": "Bitburger"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "Bitburger Braugruppe GmbH"
  },
  "material": "Glas",
  "color": "Transparent mit Goldrand",
  "weight": {
    "@type": "QuantitativeValue",
    "value": 1.8,
    "unitCode": "KGM"
  },
  "offers": {
    "@type": "Offer",
    "url": "https://shop.bitburger.de/bierglas-retro-set",
    "price": 34.90,
    "priceCurrency": "EUR",
    "priceValidUntil": "2025-12-31",
    "availability": "https://schema.org/InStock",
    "itemCondition": "https://schema.org/NewCondition",
    "seller": {
      "@type": "Organization",
      "name": "Bitburger Braugruppe"
    },
    "shippingDetails": {
      "@type": "OfferShippingDetails",
      "shippingRate": {
        "@type": "MonetaryAmount",
        "value": 4.95,
        "currency": "EUR"
      },
      "deliveryTime": {
        "@type": "ShippingDeliveryTime",
        "businessDays": {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"]
        },
        "transitTime": {
          "@type": "QuantitativeValue",
          "minValue": 2,
          "maxValue": 4,
          "unitCode": "d"
        }
      }
    },
    "hasMerchantReturnPolicy": {
      "@type": "MerchantReturnPolicy",
      "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
      "merchantReturnDays": 30
    }
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": 4.7,
    "reviewCount": 89
  },
  "review": [
    {
      "@type": "Review",
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": 5
      },
      "author": {
        "@type": "Person",
        "name": "Thomas K."
      },
      "reviewBody": "Wunderschöne Gläser, genau wie früher bei Opa!"
    }
  ]
}
```

### CollectionPage / Kategorie

```json
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Bitburger Glaswaren",
  "description": "Alle Biergläser und Glaswaren der Bitburger Braugruppe",
  "url": "https://shop.bitburger.de/glaswaren",
  "mainEntity": {
    "@type": "ItemList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "item": {
          "@type": "Product",
          "name": "Bitburger Retro Bierglas Set",
          "url": "https://shop.bitburger.de/bierglas-retro-set"
        }
      },
      {
        "@type": "ListItem",
        "position": 2,
        "item": {
          "@type": "Product",
          "name": "Bitburger Premium Pils Glas",
          "url": "https://shop.bitburger.de/premium-pils-glas"
        }
      }
    ],
    "numberOfItems": 24
  }
}
```

---

## 10. Industrie & B2B

### Corporation

```json
{
  "@context": "https://schema.org",
  "@type": "Corporation",
  "@id": "https://www.aco.com#corporation",
  "name": "ACO Group",
  "legalName": "ACO Severin Ahlmann GmbH & Co. KG",
  "description": "Global leader in drainage systems and water management solutions",
  "url": "https://www.aco.com",
  "logo": "https://www.aco.com/logo.svg",
  "foundingDate": "1946",
  "foundingLocation": {
    "@type": "Place",
    "name": "Rendsburg, Germany"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Am Ahlmannkai",
    "addressLocality": "Büdelsdorf",
    "postalCode": "24782",
    "addressCountry": "DE"
  },
  "numberOfEmployees": {
    "@type": "QuantitativeValue",
    "value": 5200
  },
  "naics": "327390",
  "isicV4": "2395",
  "slogan": "The future of drainage",
  "globalLocationNumber": "4260123456789",
  "parentOrganization": {
    "@type": "Organization",
    "name": "ACO Holding"
  },
  "subOrganization": [
    {
      "@type": "Organization",
      "name": "ACO Building Drainage",
      "description": "Drainage solutions for buildings and architecture"
    },
    {
      "@type": "Organization",
      "name": "ACO Infrastructure",
      "description": "Road and infrastructure drainage systems"
    },
    {
      "@type": "Organization",
      "name": "ACO Water Management",
      "description": "Sustainable water management and treatment"
    }
  ],
  "areaServed": {
    "@type": "Place",
    "name": "Worldwide"
  },
  "knowsAbout": ["Drainage Systems", "Water Management", "Polymer Concrete"],
  "award": [
    "German Design Award 2024",
    "iF Design Award",
    "Red Dot Design Award"
  ]
}
```

### Technisches Produkt

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "ACO Drain Multiline V150",
  "description": "High-capacity channel drain system for heavy-duty applications",
  "image": "https://www.aco.com/products/multiline-v150.jpg",
  "sku": "ACO-MLV150-1000",
  "brand": {
    "@type": "Brand",
    "name": "ACO"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "ACO Group"
  },
  "model": "Multiline V150",
  "material": "Polymer Concrete",
  "width": {
    "@type": "QuantitativeValue",
    "value": 200,
    "unitCode": "MMT"
  },
  "height": {
    "@type": "QuantitativeValue",
    "value": 210,
    "unitCode": "MMT"
  },
  "weight": {
    "@type": "QuantitativeValue",
    "value": 32,
    "unitCode": "KGM"
  },
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Load Class",
      "value": "F900 (90 tons)"
    },
    {
      "@type": "PropertyValue",
      "name": "Hydraulic Cross Section",
      "value": "264 cm²"
    },
    {
      "@type": "PropertyValue",
      "name": "Discharge Capacity",
      "value": "42.5 l/s per meter"
    },
    {
      "@type": "PropertyValue",
      "name": "Material Class",
      "value": "DIN EN 1433"
    }
  ],
  "isRelatedTo": [
    {
      "@type": "Product",
      "name": "ACO Multiline Grating",
      "url": "https://www.aco.com/products/multiline-grating"
    }
  ],
  "audience": {
    "@type": "Audience",
    "audienceType": "Civil Engineers, Architects, Construction Companies"
  },
  "category": "Infrastructure Drainage"
}
```

### TechArticle

```json
{
  "@context": "https://schema.org",
  "@type": "TechArticle",
  "headline": "ACO Multiline V150 Installation Guide",
  "description": "Technical installation manual for ACO Multiline V150 channel drainage system",
  "articleBody": "...",
  "author": {
    "@type": "Organization",
    "name": "ACO Technical Documentation"
  },
  "publisher": {
    "@type": "Organization",
    "name": "ACO Group"
  },
  "datePublished": "2025-03-15",
  "inLanguage": "en",
  "proficiencyLevel": "Expert",
  "dependencies": "DIN EN 1433, DIN 19580",
  "about": {
    "@type": "Product",
    "name": "ACO Multiline V150"
  },
  "mainEntityOfPage": "https://www.aco.com/documentation/multiline-v150-installation"
}
```

---

## 11. Energie & Utilities

### EnergyProvider / Corporation

```json
{
  "@context": "https://schema.org",
  "@type": "Corporation",
  "@id": "https://www.baywa-re.com#corporation",
  "name": "BayWa r.e. AG",
  "alternateName": "BayWa r.e.",
  "description": "Global renewable energy developer specializing in solar, wind, and energy solutions",
  "url": "https://www.baywa-re.com",
  "logo": "https://www.baywa-re.com/logo.svg",
  "foundingDate": "2009",
  "parentOrganization": {
    "@type": "Corporation",
    "name": "BayWa AG"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Arabellastraße 4",
    "addressLocality": "München",
    "postalCode": "81925",
    "addressCountry": "DE"
  },
  "numberOfEmployees": {
    "@type": "QuantitativeValue",
    "value": 5000
  },
  "naics": "221114",
  "areaServed": [
    {"@type": "Country", "name": "Germany"},
    {"@type": "Country", "name": "United States"},
    {"@type": "Country", "name": "Spain"},
    {"@type": "Country", "name": "United Kingdom"},
    {"@type": "Country", "name": "Australia"}
  ],
  "knowsAbout": [
    "Solar Energy",
    "Wind Energy",
    "Energy Storage",
    "Power Purchase Agreements",
    "Renewable Energy Development"
  ],
  "makesOffer": [
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Solar Project Development"
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Wind Farm Operations"
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Corporate PPA Solutions"
      }
    }
  ],
  "award": [
    "Global Energy Award 2024",
    "EcoVadis Gold Rating"
  ],
  "sameAs": [
    "https://www.linkedin.com/company/baywa-re",
    "https://twitter.com/baywa_re"
  ]
}
```

### Energie-Projekt als Place

```json
{
  "@context": "https://schema.org",
  "@type": "Place",
  "name": "Solarpark Weesow-Willmersdorf",
  "description": "One of Germany's largest solar parks with 465 MWp capacity",
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 52.7234,
    "longitude": 13.8456
  },
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Werneuchen",
    "addressRegion": "Brandenburg",
    "addressCountry": "DE"
  },
  "additionalProperty": [
    {
      "@type": "PropertyValue",
      "name": "Capacity",
      "value": "465 MWp"
    },
    {
      "@type": "PropertyValue",
      "name": "Annual Production",
      "value": "450 GWh"
    },
    {
      "@type": "PropertyValue",
      "name": "Households Supplied",
      "value": "150000"
    },
    {
      "@type": "PropertyValue",
      "name": "CO2 Savings",
      "value": "325000 tons/year"
    }
  ],
  "event": {
    "@type": "Event",
    "name": "Commissioning",
    "startDate": "2022-10-01"
  },
  "containedInPlace": {
    "@type": "AdministrativeArea",
    "name": "Brandenburg"
  }
}
```

---

## 12. HR & Recruiting

### JobPosting

```json
{
  "@context": "https://schema.org",
  "@type": "JobPosting",
  "title": "Senior TYPO3 Developer (m/w/d)",
  "description": "Wir suchen eine erfahrene TYPO3-Entwicklerin für Enterprise-Projekte",
  "datePosted": "2025-10-01",
  "validThrough": "2025-12-31",
  "employmentType": ["FULL_TIME", "PART_TIME"],
  "hiringOrganization": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH",
    "sameAs": "https://www.dkd.de",
    "logo": "https://www.dkd.de/logo.png"
  },
  "jobLocation": {
    "@type": "Place",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Frankfurt am Main",
      "addressRegion": "Hessen",
      "addressCountry": "DE"
    }
  },
  "jobLocationType": "TELECOMMUTE",
  "applicantLocationRequirements": {
    "@type": "Country",
    "name": "Germany"
  },
  "baseSalary": {
    "@type": "MonetaryAmount",
    "currency": "EUR",
    "value": {
      "@type": "QuantitativeValue",
      "minValue": 55000,
      "maxValue": 75000,
      "unitText": "YEAR"
    }
  },
  "skills": ["TYPO3", "PHP", "Apache Solr", "JavaScript", "Docker"],
  "qualifications": "Mindestens 3 Jahre Erfahrung mit TYPO3 Extension-Entwicklung",
  "responsibilities": "Entwicklung und Wartung von Enterprise TYPO3-Projekten",
  "benefits": "Remote-Option, 30 Tage Urlaub, Weiterbildungsbudget, Konferenzbesuche"
}
```

### Course / Schulung

```json
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "TYPO3 Solr Masterclass",
  "description": "Intensivschulung zur professionellen Solr-Integration in TYPO3",
  "provider": {
    "@type": "Organization",
    "name": "dkd Internet Service GmbH"
  },
  "instructor": {
    "@type": "Person",
    "name": "Olivier Dobberkau"
  },
  "courseCode": "SOLR-ADV-01",
  "educationalLevel": "Advanced",
  "inLanguage": "de",
  "numberOfCredits": 16,
  "occupationalCredentialAwarded": "TYPO3 Solr Expert Certificate",
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "onsite",
    "startDate": "2025-12-10",
    "endDate": "2025-12-11",
    "location": {
      "@type": "Place",
      "name": "dkd Office Frankfurt",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Frankfurt am Main"
      }
    },
    "offers": {
      "@type": "Offer",
      "price": 1490,
      "priceCurrency": "EUR",
      "availability": "https://schema.org/InStock"
    }
  }
}
```

---

## 13. Podcast & Audio

### PodcastSeries

```json
{
  "@context": "https://schema.org",
  "@type": "PodcastSeries",
  "name": "TYPO3 Community Talk",
  "description": "Der Podcast rund um TYPO3, Open Source und die Menschen dahinter",
  "url": "https://podcast.typo3.org",
  "webFeed": "https://podcast.typo3.org/feed.xml",
  "image": "https://podcast.typo3.org/cover.jpg",
  "author": {
    "@type": "Organization",
    "name": "TYPO3 Association"
  },
  "publisher": {
    "@type": "Organization",
    "name": "TYPO3 Association"
  },
  "inLanguage": ["de", "en"],
  "genre": ["Technology", "Open Source", "Web Development"],
  "startDate": "2020-03-15",
  "sameAs": [
    "https://open.spotify.com/show/typo3communitytalk",
    "https://podcasts.apple.com/podcast/typo3-community-talk",
    "https://www.youtube.com/@typo3podcast"
  ]
}
```

### PodcastEpisode

```json
{
  "@context": "https://schema.org",
  "@type": "PodcastEpisode",
  "name": "Vector Search Revolution mit Olivier Dobberkau",
  "description": "Olivier Dobberkau spricht über die Integration von Vektorsuche in Apache Solr",
  "url": "https://podcast.typo3.org/episodes/vector-search-revolution",
  "datePublished": "2025-10-20",
  "duration": "PT52M30S",
  "episodeNumber": 87,
  "partOfSeries": {
    "@type": "PodcastSeries",
    "name": "TYPO3 Community Talk",
    "url": "https://podcast.typo3.org"
  },
  "associatedMedia": {
    "@type": "AudioObject",
    "contentUrl": "https://podcast.typo3.org/episodes/87/audio.mp3",
    "encodingFormat": "audio/mpeg",
    "duration": "PT52M30S"
  },
  "actor": [
    {
      "@type": "Person",
      "name": "Olivier Dobberkau",
      "jobTitle": "CEO dkd Internet Service GmbH"
    }
  ],
  "director": {
    "@type": "Person",
    "name": "Host Name"
  },
  "transcript": "https://podcast.typo3.org/episodes/87/transcript.txt",
  "keywords": ["Vector Search", "Solr", "TYPO3", "Semantic Search", "AI"]
}
```

---

## 14. B2B Konfigurationsprodukte

### Product mit ProductModel Varianten

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "@id": "https://www.aco.com/products/multiline#product",
  "name": "ACO Drain Multiline",
  "description": "Modulares Entwässerungsrinnensystem für verschiedene Belastungsklassen",
  "brand": {
    "@type": "Brand",
    "name": "ACO"
  },
  "manufacturer": {
    "@type": "Organization",
    "name": "ACO Group"
  },
  "category": "Drainage Systems",
  "image": "https://www.aco.com/products/multiline-family.jpg",
  "model": [
    {
      "@type": "ProductModel",
      "name": "Multiline V100",
      "description": "Standardrinne für leichte bis mittlere Belastung",
      "sku": "ACO-MLV100",
      "width": {
        "@type": "QuantitativeValue",
        "value": 130,
        "unitCode": "MMT"
      },
      "additionalProperty": [
        {"@type": "PropertyValue", "name": "Load Class", "value": "A15 - D400"},
        {"@type": "PropertyValue", "name": "Hydraulic Cross Section", "value": "148 cm²"}
      ],
      "offers": {
        "@type": "AggregateOffer",
        "lowPrice": 45,
        "highPrice": 120,
        "priceCurrency": "EUR",
        "offerCount": 8
      }
    },
    {
      "@type": "ProductModel",
      "name": "Multiline V150",
      "description": "Hochleistungsrinne für schwere Belastung",
      "sku": "ACO-MLV150",
      "width": {
        "@type": "QuantitativeValue",
        "value": 200,
        "unitCode": "MMT"
      },
      "additionalProperty": [
        {"@type": "PropertyValue", "name": "Load Class", "value": "D400 - F900"},
        {"@type": "PropertyValue", "name": "Hydraulic Cross Section", "value": "264 cm²"}
      ],
      "offers": {
        "@type": "AggregateOffer",
        "lowPrice": 85,
        "highPrice": 180,
        "priceCurrency": "EUR",
        "offerCount": 12
      }
    },
    {
      "@type": "ProductModel",
      "name": "Multiline V200",
      "description": "Großkapazitätsrinne für extreme Anforderungen",
      "sku": "ACO-MLV200",
      "width": {
        "@type": "QuantitativeValue",
        "value": 260,
        "unitCode": "MMT"
      },
      "additionalProperty": [
        {"@type": "PropertyValue", "name": "Load Class", "value": "F900"},
        {"@type": "PropertyValue", "name": "Hydraulic Cross Section", "value": "462 cm²"}
      ],
      "offers": {
        "@type": "AggregateOffer",
        "lowPrice": 140,
        "highPrice": 290,
        "priceCurrency": "EUR",
        "offerCount": 6
      }
    }
  ],
  "isRelatedTo": [
    {"@type": "Product", "name": "ACO Multiline Gratings", "url": "https://www.aco.com/products/multiline-gratings"},
    {"@type": "Product", "name": "ACO Multiline Accessories", "url": "https://www.aco.com/products/multiline-accessories"}
  ],
  "hasMerchantReturnPolicy": {
    "@type": "MerchantReturnPolicy",
    "returnPolicyCategory": "https://schema.org/MerchantReturnNotPermitted"
  }
}
```

### Konfigurierbares Produkt

```json
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "dkd TYPO3 Enterprise Support",
  "description": "Konfigurierbares Support-Paket für TYPO3 Enterprise-Installationen",
  "brand": {
    "@type": "Brand",
    "name": "dkd"
  },
  "offers": {
    "@type": "AggregateOffer",
    "lowPrice": 2400,
    "highPrice": 48000,
    "priceCurrency": "EUR",
    "offerCount": 27,
    "offers": [
      {
        "@type": "Offer",
        "name": "Basic - 8h/Jahr",
        "price": 2400,
        "priceCurrency": "EUR",
        "itemOffered": {
          "@type": "Service",
          "name": "Basic Support"
        },
        "additionalProperty": [
          {"@type": "PropertyValue", "name": "Response Time", "value": "24h"},
          {"@type": "PropertyValue", "name": "Availability", "value": "Business Hours"}
        ]
      },
      {
        "@type": "Offer",
        "name": "Professional - 24h/Jahr",
        "price": 6000,
        "priceCurrency": "EUR",
        "itemOffered": {
          "@type": "Service",
          "name": "Professional Support"
        },
        "additionalProperty": [
          {"@type": "PropertyValue", "name": "Response Time", "value": "4h"},
          {"@type": "PropertyValue", "name": "Availability", "value": "Extended Hours (8-20h)"}
        ]
      },
      {
        "@type": "Offer",
        "name": "Enterprise - Unlimited",
        "price": 12000,
        "priceCurrency": "EUR",
        "itemOffered": {
          "@type": "Service",
          "name": "Enterprise Support"
        },
        "additionalProperty": [
          {"@type": "PropertyValue", "name": "Response Time", "value": "2h"},
          {"@type": "PropertyValue", "name": "Availability", "value": "24/7"},
          {"@type": "PropertyValue", "name": "Dedicated Contact", "value": "Yes"}
        ]
      }
    ]
  },
  "additionalProperty": [
    {"@type": "PropertyValue", "name": "Add-On: Solr Support", "value": "+30%"},
    {"@type": "PropertyValue", "name": "Add-On: Security Monitoring", "value": "ab 200€/Monat"},
    {"@type": "PropertyValue", "name": "Add-On: Performance Monitoring", "value": "ab 150€/Monat"}
  ]
}
```

### IndividualProduct

```json
{
  "@context": "https://schema.org",
  "@type": "IndividualProduct",
  "name": "ACO Custom Drainage Solution - Frankfurt Airport Terminal 3",
  "description": "Maßgefertigte Entwässerungslösung für das neue Terminal 3",
  "serialNumber": "ACO-FRA-T3-2024-001",
  "productionDate": "2024-06-15",
  "manufacturer": {
    "@type": "Organization",
    "name": "ACO Group"
  },
  "isVariantOf": {
    "@type": "Product",
    "name": "ACO Drain Multiline V200"
  },
  "additionalProperty": [
    {"@type": "PropertyValue", "name": "Total Length", "value": "4500m"},
    {"@type": "PropertyValue", "name": "Custom Grating Design", "value": "Fraport Corporate Pattern"},
    {"@type": "PropertyValue", "name": "Special Coating", "value": "Anti-Slip Aviation Grade"}
  ],
  "itemCondition": "https://schema.org/NewCondition"
}
```

---

## 15. Spezielle Schemas

### Dataset

```json
{
  "@context": "https://schema.org",
  "@type": "Dataset",
  "name": "ACO Multiline Product Data",
  "description": "Complete technical specifications and BIM data for ACO Multiline systems",
  "url": "https://www.aco.com/downloads/multiline-data",
  "creator": {
    "@type": "Organization",
    "name": "ACO Group"
  },
  "datePublished": "2025-01-15",
  "dateModified": "2025-10-01",
  "license": "https://creativecommons.org/licenses/by-nc/4.0/",
  "distribution": [
    {
      "@type": "DataDownload",
      "encodingFormat": "application/pdf",
      "contentUrl": "https://www.aco.com/downloads/multiline-specs.pdf",
      "name": "Technical Specifications PDF"
    },
    {
      "@type": "DataDownload",
      "encodingFormat": "application/step",
      "contentUrl": "https://www.aco.com/downloads/multiline-bim.stp",
      "name": "BIM 3D Model (STEP)"
    },
    {
      "@type": "DataDownload",
      "encodingFormat": "application/dwg",
      "contentUrl": "https://www.aco.com/downloads/multiline-cad.dwg",
      "name": "CAD Drawing (DWG)"
    }
  ],
  "keywords": ["Drainage", "BIM", "CAD", "Technical Data", "Product Specifications"]
}
```

### DefinedTermSet (Glossar)

```json
{
  "@context": "https://schema.org",
  "@type": "DefinedTermSet",
  "name": "TYPO3 Glossar",
  "description": "Fachbegriffe und Definitionen rund um TYPO3 CMS",
  "url": "https://www.dkd.de/glossar",
  "inLanguage": "de",
  "hasDefinedTerm": [
    {
      "@type": "DefinedTerm",
      "name": "Extension",
      "description": "Eine Erweiterung, die TYPO3 um zusätzliche Funktionen ergänzt",
      "inDefinedTermSet": "https://www.dkd.de/glossar"
    },
    {
      "@type": "DefinedTerm",
      "name": "TypoScript",
      "description": "Die Konfigurationssprache von TYPO3 zur Steuerung des Frontend-Renderings",
      "inDefinedTermSet": "https://www.dkd.de/glossar"
    },
    {
      "@type": "DefinedTerm",
      "name": "Fluid",
      "description": "Die Template-Engine von TYPO3 für die Frontend-Ausgabe",
      "inDefinedTermSet": "https://www.dkd.de/glossar"
    }
  ]
}
```

### SpecialAnnouncement

```json
{
  "@context": "https://schema.org",
  "@type": "SpecialAnnouncement",
  "name": "TYPO3 Security Update Required",
  "text": "Kritisches Sicherheitsupdate für TYPO3 12.4 verfügbar. Alle Installationen sollten umgehend aktualisiert werden.",
  "datePosted": "2025-10-28T10:00:00+01:00",
  "expires": "2025-11-28T10:00:00+01:00",
  "category": "https://www.wikidata.org/wiki/Q7397",
  "announcementLocation": {
    "@type": "WebSite",
    "name": "TYPO3 Security Advisories",
    "url": "https://typo3.org/security"
  },
  "spatialCoverage": {
    "@type": "Place",
    "name": "Worldwide"
  },
  "newsUpdatesAndGuidelines": "https://typo3.org/security/advisory/TYPO3-SA-2025-001"
}
```

### Multisite mit hreflang

```json
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "@id": "https://www.baywa-re.com/en/solar#webpage",
  "url": "https://www.baywa-re.com/en/solar",
  "name": "Solar Energy Solutions",
  "inLanguage": "en",
  "translationOfWork": {
    "@type": "WebPage",
    "@id": "https://www.baywa-re.com/de/solar#webpage",
    "url": "https://www.baywa-re.com/de/solar",
    "name": "Solarenergie Lösungen",
    "inLanguage": "de"
  },
  "workTranslation": [
    {"@type": "WebPage", "url": "https://www.baywa-re.com/es/solar", "inLanguage": "es"},
    {"@type": "WebPage", "url": "https://www.baywa-re.com/fr/solaire", "inLanguage": "fr"},
    {"@type": "WebPage", "url": "https://www.baywa-re.com/it/solare", "inLanguage": "it"}
  ],
  "isPartOf": {
    "@type": "WebSite",
    "@id": "https://www.baywa-re.com#website"
  }
}
```

---

## 16. Kombinierte Schemas

### @graph Beispiel

Für Seiten mit mehreren zusammenhängenden Schemas:

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://www.dkd.de/leistungen/typo3#webpage",
      "url": "https://www.dkd.de/leistungen/typo3",
      "name": "TYPO3 Entwicklung - dkd Internet Service",
      "isPartOf": {
        "@id": "https://www.dkd.de#website"
      },
      "breadcrumb": {
        "@id": "https://www.dkd.de/leistungen/typo3#breadcrumb"
      }
    },
    {
      "@type": "WebSite",
      "@id": "https://www.dkd.de#website",
      "url": "https://www.dkd.de",
      "name": "dkd Internet Service GmbH",
      "publisher": {
        "@id": "https://www.dkd.de#organization"
      }
    },
    {
      "@type": "Organization",
      "@id": "https://www.dkd.de#organization",
      "name": "dkd Internet Service GmbH",
      "url": "https://www.dkd.de",
      "logo": {
        "@type": "ImageObject",
        "url": "https://www.dkd.de/logo.png"
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://www.dkd.de/leistungen/typo3#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@id": "https://www.dkd.de",
            "name": "Home"
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@id": "https://www.dkd.de/leistungen",
            "name": "Leistungen"
          }
        },
        {
          "@type": "ListItem",
          "position": 3,
          "item": {
            "@id": "https://www.dkd.de/leistungen/typo3",
            "name": "TYPO3 Entwicklung"
          }
        }
      ]
    },
    {
      "@type": "Service",
      "name": "TYPO3 Entwicklung",
      "provider": {
        "@id": "https://www.dkd.de#organization"
      },
      "description": "Enterprise TYPO3 Entwicklung mit Solr-Integration"
    }
  ]
}
```

---

## 17. Validierung & Best Practices

### Validierung

Nutze folgende Tools zur Validierung:

- **Google Rich Results Test**: https://search.google.com/test/rich-results
- **Schema.org Validator**: https://validator.schema.org/
- **JSON-LD Playground**: https://json-ld.org/playground/

### Best Practices

1. **Immer `@context` angeben**: `"@context": "https://schema.org"`
2. **`@id` für Referenzierung nutzen**: Ermöglicht Verknüpfungen zwischen Schemas
3. **`@graph` für multiple Schemas**: Wenn eine Seite mehrere Entitäten beschreibt
4. **Konsistente URLs**: Immer vollständige URLs mit https://
5. **Aktuelle Daten**: `dateModified` bei Änderungen aktualisieren
6. **Pflichtfelder beachten**: Google erfordert bestimmte Properties für Rich Results
7. **Keine Duplikate**: Jede Entität nur einmal pro Seite
8. **Hierarchie nutzen**: `isPartOf`, `parentOrganization`, etc.

### Google Rich Results Anforderungen

| Schema | Pflichtfelder |
|--------|---------------|
| Article | headline, author, datePublished, image |
| Product | name, image, offers (price, priceCurrency, availability) |
| FAQPage | mainEntity mit Question/Answer |
| JobPosting | title, description, datePosted, hiringOrganization |
| Event | name, startDate, location |
| LocalBusiness | name, address |
| Review | author, reviewRating, itemReviewed |

---

## Changelog

- **2025-02**: Initiale Erstellung mit allen Basis-Schemas
- Enthält: Organization, Person, Service, Article, Event, Product, Software, NGO, E-Commerce, B2B, Podcast, und mehr

---

*Erstellt für dkd Internet Service GmbH und TYPO3-Projekte*
