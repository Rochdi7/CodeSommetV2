<?php

return [
    'title' => 'Free Sitemap URL Extractor – Export to CSV | CodeSommet',
    'meta_description' => 'Free sitemap URL extractor: pull every URL from a site\'s XML sitemaps (index, gzip) with lastmod and images, and spot duplicates. Export CSV.',
    'meta_keywords' => 'sitemap extractor,sitemap url extractor,list sitemap urls,sitemap xml to csv,sitemap index,lastmod,all pages of a website',
    'og_title' => 'Free Sitemap URL Extractor – XML Sitemap to CSV',
    'og_description' => 'Every URL from a site\'s sitemaps in one click, with lastmod and per-folder statistics. Export to CSV / JSON.',
    'twitter_description' => 'List every URL in a site\'s XML sitemaps, sitemap indexes included, and export to CSV.',

    'breadcrumb' => 'Sitemap Extractor',
    'h1' => 'Free Sitemap URL Extractor (XML Sitemaps)',
    'intro' => 'Enter a website or a sitemap: we follow sitemap indexes, read the files (even compressed ones) and return the complete list of URLs with their dates, ready to export.',
    'usage' => 'sitemaps read',

    'label_url' => 'Website or sitemap URL',
    'btn_submit' => 'Extract URLs',

    'how' => [
        'Enter the website address (we look for sitemaps declared in robots.txt and in the usual locations) or the direct URL of a sitemap or sitemap index.',
        'Indexes are followed, .gz files are decompressed, and each URL is recorded with its lastmod, priority and images.',
        'Filter the list, review the detected anomalies, then export to CSV or JSON to cross-check it with a crawl or Search Console.',
    ],
    'faq_intro' => 'Building and using an XML sitemap the right way',
    'faq' => [
        ['q' => 'Why extract the URLs from a sitemap?', 'a' => 'To compare what you declare to Google with what actually exists: orphan pages (in the sitemap but with no internal link), pages missing from the sitemap, non-canonical URLs, forgotten sections. It is also the fastest way to get the list of a competitor\'s pages.'],
        ['q' => 'What are the limits of a sitemap?', 'a' => '50,000 URLs and 50 MB (uncompressed) per file. Beyond that, use a sitemap index that points to several files. The tool reads up to 25 files and 10,000 URLs per analysis.'],
        ['q' => 'Does lastmod matter?', 'a' => 'Google uses it to prioritize crawling, provided it is reliable: if it is identical on every page or updated without any real change, it is ignored. Changefreq and priority are no longer taken into account.'],
        ['q' => 'Why flag URLs from another host?', 'a' => 'A sitemap can only list URLs from the host that serves it (www.example.com and example.com are two different hosts). Other URLs are ignored, unless cross-verified in Search Console.'],
        ['q' => 'Is a sitemap enough to get my pages indexed?', 'a' => 'No. It helps with discovery, but indexing depends on page quality, internal linking and directives (canonical, noindex). A page that only appears in the sitemap and has no internal link is often crawled but rarely indexed.'],
        ['q' => 'Does the tool read image, video and news sitemaps?', 'a' => 'It counts the images declared per URL (image:image tags). Video and news extensions are accepted but their specific fields are not extracted.'],
    ],
    'related' => [
        ['slug' => 'sitemap-validator', 'title' => 'Sitemap Validator', 'desc' => 'Check that your sitemap is valid XML'],
        ['slug' => 'crawl-optimization-checker', 'title' => 'Crawl Optimization', 'desc' => 'Links, redirects and pages that waste crawl budget'],
        ['slug' => 'crawl-visualizer', 'title' => 'Crawl Visualizer', 'desc' => 'Cross-check sitemap and internal links to find orphan pages'],
    ],
    'cta' => [
        'title' => 'Thousands of Pages to Get in Order?',
        'text' => 'We structure sitemaps, canonicals and internal linking so Google crawls and indexes what matters',
    ],
    'card_title' => 'Sitemap URL Extractor',
    'card_desc' => 'Every URL in a site\'s sitemaps, indexes followed, with lastmod and anomalies, CSV export',
    'x_placeholder_url' => 'https://example.com or https://example.com/sitemap.xml',
    'x_stat_urls' => 'URLs',
    'x_files_read' => 'Files read',
    'x_stat_images' => 'Images',
    'x_stat_with_lastmod' => 'With lastmod',
    'x_stat_newest' => 'Last modified',
    'x_anomalies' => 'Anomalies',
    'x_by_folder' => 'By folder',
    'x_extracted_urls' => 'Extracted URLs',
    'x_filter_urls' => 'Filter URLs…',
];
