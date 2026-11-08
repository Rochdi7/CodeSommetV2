<?php

return [
    'title' => 'Free E-E-A-T Signals Checker | CodeSommet',
    'meta_description' => 'Free E-E-A-T checker: audit a page\'s trust signals: HTTPS, legal pages, contact, Organization schema, author, dates, profiles and cited sources.',
    'meta_keywords' => 'eeat,e-e-a-t,eeat audit,trust signals,expertise,author,organization schema,content quality,google quality rater',
    'og_title' => 'Free E-E-A-T Signals Checker',
    'og_description' => 'Trust, authority, expertise, experience: list the signals present and missing on a page, rule by rule.',
    'twitter_description' => 'A page\'s trust, expertise and experience signals, checked rule by rule.',
    'breadcrumb' => 'E-E-A-T Signals',
    'h1' => 'Free E-E-A-T Signals Checker',
    'intro' => 'Who is behind this page, how can they be reached, and what does the content rely on? Check the trust, authority, expertise and experience signals visible in the HTML in a single scan.',
    'btn_submit' => 'Check signals',
    'fields' => [
        ['name' => 'url', 'label' => 'Page to analyze', 'type' => 'url', 'required' => true,
            'placeholder' => 'https://example.com/blog/article',
            'help' => 'A public page: article, service page or homepage.'],
    ],
    'score_note' => 'A signal coverage score, not a Google rating: E-E-A-T is not a single ranking factor and off-site reputation cannot be read from a page. “Not scored” checks do not apply to this type of page.',
    'signals_title' => 'Signals found on the page',
    'how' => [
        'Enter the URL of a public page.',
        'The tool downloads the page and applies 13 documented rules: HTTPS, legal pages, contact, organization, address, “About”, profiles, sources, author, portfolio, reviews, dates, amount of text.',
        'Fix the “Issues” first, then the “To improve” items; export the list as CSV to share it.',
    ],
    'faq_intro' => 'Understanding E-E-A-T signals',
    'faq' => [
        ['q' => 'What does E-E-A-T mean?',
            'a' => 'Experience, Expertise, Authoritativeness, Trustworthiness: the criteria Google\'s quality raters use to judge a page\'s quality. Trust matters most: content should show who wrote it, who publishes it and how to reach them.'],
        ['q' => 'Is this score Google\'s score?',
            'a' => 'No. Google does not publish any E-E-A-T score. This tool checks signals observable in a page\'s HTML; it measures neither the brand\'s reputation across the web nor the actual quality of the content, which require a human read.'],
        ['q' => 'Why is the author “not scored” on my page?',
            'a' => 'An author and a date are expected on an article or a guide. On a homepage or a service page, the tool does not require them and excludes them from the score.'],
        ['q' => 'How does the tool detect “About” pages or legal notices?',
            'a' => 'From the URL and text of the links on the page (“about”, “who we are”, “legal notice”, “privacy”…). A page that exists but is not linked anywhere is not detected — and does not help visitors either.'],
    ],
    'related' => [
        ['slug' => 'ai-readiness-checker', 'title' => 'AI Search Readiness', 'desc' => 'Check whether AI engines can read and cite your page.'],
        ['slug' => 'structured-data-extractor', 'title' => 'Structured Data Extractor', 'desc' => 'Inspect the page\'s Organization, Article or LocalBusiness JSON-LD.'],
        ['slug' => 'security-headers-checker', 'title' => 'HTTP Security Headers', 'desc' => 'HSTS, CSP and cookies: A to F grade'],
    ],
    'usage' => 'pages analyzed',
    'cta' => [
        'title' => 'Boost Your Site\'s Credibility?',
        'text' => 'We structure team pages, case studies, legal notices and organization data to earn the trust of visitors and search engines alike',
    ],
    'card_title' => 'E-E-A-T Signals Checker',
    'card_desc' => 'Trust, author, contact, legal pages, profiles, sources and dates: a page\'s E-E-A-T signals, rule by rule',
];
