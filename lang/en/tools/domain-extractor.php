<?php

return [
    'title' => 'Free Domain Extractor – Get Unique Domains | CodeSommet',
    'meta_description' => 'Free domain extractor: pull unique domains from a list of URLs or backlinks, with URL counts per domain and .co.uk-style suffixes. Runs 100% locally.',
    'meta_keywords' => 'extract domains,unique domains,url list to domains,domain extractor,referring domains backlinks,root domain name',
    'og_title' => 'Free Unique Domain Extractor',
    'og_description' => 'Turn a list of URLs or backlinks into a list of unique domains, with the number of URLs per domain.',
    'twitter_description' => 'Extract unique domains from a list of URLs, right in your browser.',

    'breadcrumb' => 'Domain Extractor',
    'h1' => 'Free Domain Extractor for URL Lists',
    'intro' => 'Turn a list of URLs — a backlink export, a crawl, a prospect list — into unique domains, with the number of URLs for each.',
    'usage' => 'lists analyzed',

    'label_input' => 'URLs or hostnames (one per line)',
    'label_mode' => 'Level',
    'mode_root' => 'Root domain (blog.example.co.ma → example.co.ma)',
    'mode_host' => 'Full hostname (without www.)',
    'btn_submit' => 'Extract domains',

    'how' => [
        'Paste your URLs or hostnames, one per line.',
        'Choose the root domain or the full hostname.',
        'Copy the list of unique domains or export the table as CSV.',
    ],
    'faq_intro' => 'Domains, subdomains and public suffixes',
    'faq' => [
        ['q' => 'What is the root domain?', 'a' => 'It is the name registered with a registrar, without subdomains: blog.example.com becomes example.com. For two-level extensions such as .co.ma, .co.uk or .com.br, the tool keeps the extra level (example.co.ma).'],
        ['q' => 'Which multi-level extensions are recognized?', 'a' => 'A list of the most common public suffixes (Morocco, France, United Kingdom, Brazil, Australia, Japan, India, Africa…), built into the page. For a rare suffix that is not listed, use the “full hostname” mode.'],
        ['q' => 'How is this useful for SEO?', 'a' => 'To count the referring domains in a backlink export, to prepare a domain-level disavow file, or to deduplicate a prospecting list.'],
        ['q' => 'Is my data sent anywhere?', 'a' => 'No. Extraction happens entirely in your browser: the list is neither sent to our servers nor stored. You can safely paste a backlink export, a prospect list or confidential internal URLs.'],
    ],
    'related' => [
        ['slug' => 'url-editor', 'title' => 'Bulk URL Editor', 'desc' => 'Clean up and deduplicate your URL lists'],
        ['slug' => 'expired-domain-checker', 'title' => 'Expired Domain Checker', 'desc' => 'Availability and expiry from the registries'],
        ['slug' => 'domain-health-checker', 'title' => 'Domain Health', 'desc' => 'HTTPS, robots.txt, sitemap and essential tags'],
    ],
    'cta' => [
        'title' => 'Need a Backlink Profile Audit?',
        'text' => 'We analyze your referring domains and build a sustainable link-building strategy',
    ],
    'card_title' => 'Domain Extractor',
    'card_desc' => 'Unique domains from a list of URLs or backlinks, with the number of URLs per domain',
    'x_0_ligne' => '0 lines',
    'x_lignes_analysees' => 'Lines analyzed',
    'x_domaines_uniques' => 'Unique domains',
    'x_url_valides' => 'Valid URLs',
    'x_lignes_non_valides' => 'Invalid lines',
    'x_url_par_domaine' => 'URLs per domain',
];
