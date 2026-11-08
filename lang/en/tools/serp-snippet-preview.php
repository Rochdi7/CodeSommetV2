<?php

return [
    'title' => 'Free SERP Snippet Preview – Google Title & Meta | CodeSommet',
    'meta_description' => 'Free SERP snippet preview: see your Google result on desktop and mobile and measure title and meta description width in pixels. Try it now.',
    'meta_keywords' => 'serp preview,serp snippet preview,google snippet simulator,seo title length,meta description pixels,google preview tool,title tag checker,meta description checker',
    'og_title' => 'Free SERP Snippet Preview – Google Title & Meta Simulator',
    'og_description' => 'Simulate your Google snippet (desktop, mobile, dark mode), measure your title and description in pixels and fix truncation before you publish.',
    'twitter_description' => 'Simulate your Google snippet and measure your title and meta description in pixels to avoid truncation.',

    'breadcrumb' => 'SERP Preview',
    'h1' => 'Free SERP Snippet Preview: Google Title & Meta',
    'intro' => 'See your page the way Google will display it, on desktop and mobile, and check that the title and description fit the available space – measured in pixels, not just characters.',
    'usage' => 'snippets simulated',

    'label_url' => 'Page URL',
    'btn_fetch' => 'Load from URL',
    'label_title' => 'Title tag',
    'label_description' => 'Meta description',
    'label_keyword' => 'Target keyword (bolded in the preview)',
    'label_date' => 'Displayed date (optional)',
    'btn_submit' => 'Analyze snippet',
    'placeholder_title' => 'Web Agency in Casablanca – Websites & Apps | CodeSommet',
    'placeholder_description' => 'Custom websites, apps and SaaS platforms. Free quote within 24 hours.',

    'how' => [
        'Paste your title and meta description, or enter the URL of an existing page to fetch them automatically.',
        'The preview updates live: switch between desktop and mobile, light and dark, and watch for truncation.',
        'Adjust until the width gauges turn green, then copy the summary or export the analysis.',
    ],
    'faq_intro' => 'Understanding pixel measurement and Google\'s display limits',
    'faq' => [
        ['q' => 'Why measure in pixels rather than characters?', 'a' => 'Google truncates titles and descriptions based on their on-screen width, not their character count. A title full of “W”s and capital letters is cut off well before 60 characters, while a title made of “i”s and “l”s can show 70. This tool measures text with the font and size Google uses (Arial 20 px for the title, 14 px for the description).'],
        ['q' => 'Which limits are used?', 'a' => 'On desktop, the title gets about 580 px on one line and the description about 990 px over two lines. On mobile, the title can take two lines (about 920 px) and the description three (about 1,300 px). These values change as Google runs tests, so keep a safety margin.'],
        ['q' => 'Does Google rewrite my titles?', 'a' => 'Yes, in a significant share of cases: when the title is too long, stuffed with keywords, identical across several pages or far from the H1. A short, descriptive title consistent with the H1 is the most likely to be shown as is.'],
        ['q' => 'Does the meta description affect rankings?', 'a' => 'Not directly. It affects click-through rate: a clear description that matches search intent and contains the keyword (shown in bold) earns more clicks at the same position. Google may also replace it with an excerpt from the page if it finds it less relevant.'],
        ['q' => 'What is the dark mode preview for?', 'a' => 'Google shows results in a dark theme to users who have enabled it. Colors change but widths do not: the dark preview is mainly for checking how your snippet looks visually.'],
        ['q' => 'Does the tool store my text?', 'a' => 'No. The preview and measurements are calculated in your browser. Only fetching from a URL goes through our servers, which do not keep the page.'],
    ],
    'related' => [
        ['slug' => 'meta-tag-generator', 'title' => 'Meta Tag Generator', 'desc' => 'Write optimized title and description tags'],
        ['slug' => 'og-preview-generator', 'title' => 'Open Graph Preview', 'desc' => 'Preview how your page looks when shared on social media'],
        ['slug' => 'meta-extractor', 'title' => 'Metadata Extractor', 'desc' => 'Titles and descriptions for hundreds of URLs'],
    ],
    'cta' => [
        'title' => 'Need to Optimize All Your Pages?',
        'text' => 'We audit and rewrite your titles and descriptions site-wide to win more clicks without changing your rankings',
    ],
    'card_title' => 'Google SERP Preview',
    'card_desc' => 'Simulate your Google snippet and measure title and description in pixels',
    'x_count_zero' => '0 chars · 0 px',
    'x_device' => 'Device',
    'x_tab_desktop' => 'Desktop',
    'x_tab_mobile' => 'Mobile',
    'x_dark_mode' => 'Dark mode',
    'x_checks' => 'Checks',
];
