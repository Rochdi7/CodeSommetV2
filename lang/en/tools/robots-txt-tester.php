<?php

return [
    'title' => 'Free Robots.txt Tester – Is a URL Blocked? | CodeSommet',
    'meta_description' => 'Free robots.txt tester: check URLs against your robots.txt for Googlebot, Bingbot, GPTBot or any bot and see the rule applied. Test your URLs now.',
    'meta_keywords' => 'robots.txt tester,robots txt checker,url blocked by googlebot,check robots.txt,disallow allow test,robots txt validator,blocked crawl',
    'og_title' => 'Free Robots.txt Tester – Check if a URL Is Blocked',
    'og_description' => 'Test your URLs against your robots.txt for any bot and see the exact rule that applies.',
    'twitter_description' => 'Test your URLs against your robots.txt for Googlebot, Bingbot, GPTBot and more.',

    'breadcrumb' => 'Robots.txt Tester',
    'h1' => 'Free Robots.txt Tester: Is a URL Blocked?',
    'intro' => 'Check, URL by URL and bot by bot, what your robots.txt file allows or blocks — with the exact rule that wins, just like Google does it.',
    'usage' => 'tests run',

    'label_site' => 'Site to test (robots.txt is fetched automatically)',
    'label_content' => 'Or paste a robots.txt (takes priority if filled in)',
    'label_urls' => 'URLs to test (one per line, 100 max.)',
    'label_agents' => 'Bots',
    'label_custom_agent' => 'Other bot (User-agent token)',
    'btn_submit' => 'Test URLs',
    'placeholder_urls' => "https://example.com/\nhttps://example.com/admin/\nhttps://example.com/blog/article?utm_source=x",

    'how' => [
        'Enter your site address — we read its robots.txt — or paste the content of a file you are preparing.',
        'List the URLs to check and tick the bots you care about (Googlebot, Bingbot, AI bots, or a custom token).',
        'Read the decision per URL and per bot and the rule that applies, then fix the flagged groups, patterns or syntax.',
    ],
    'faq_intro' => 'Understanding robots.txt decisions',
    'faq' => [
        ['q' => 'How does a bot choose its group of rules?', 'a' => 'It looks for the group whose User-agent is the longest prefix of its own name: Googlebot-Image uses the “Googlebot-Image” group if it exists, otherwise “Googlebot”, otherwise “*”. A dedicated group, even an empty one, fully replaces the “*” group — it is not added to it.'],
        ['q' => 'Which rule wins when several match?', 'a' => 'The rule with the longest (most specific) pattern. When lengths are equal, Allow wins over Disallow. So “Disallow: /blog” blocks “/blog/article”, unless “Allow: /blog/article” is present.'],
        ['q' => 'What do “*” and “$” mean in a pattern?', 'a' => '“*” matches any sequence of characters and “$” marks the end of the URL. “Disallow: /*?sort=” blocks any URL containing that parameter; “Disallow: /*.pdf$” blocks PDFs but not “file.pdf?v=2”.'],
        ['q' => 'Does robots.txt prevent indexing?', 'a' => 'No: it prevents crawling. A blocked URL can still appear in Google if other pages link to it, but without a snippet. To deindex a page, let the bot access it and use a noindex meta robots tag.'],
        ['q' => 'What happens if the file is missing or returns an error?', 'a' => 'A 404 code is treated as “everything is allowed”. However, repeated server errors (5xx) can lead Google to treat the whole site as disallowed: keep an eye on the file’s availability.'],
        ['q' => 'Are Crawl-delay and Noindex taken into account?', 'a' => 'Google ignores them. Bing and Yandex respect Crawl-delay. The Noindex directive in robots.txt has not been supported since 2019: use the meta tag or the X-Robots-Tag header instead.'],
    ],
    'related' => [
        ['slug' => 'robots-validator', 'title' => 'Robots.txt Validator', 'desc' => 'Check the overall syntax of your file'],
        ['slug' => 'crawl-optimization-checker', 'title' => 'Crawl Optimization', 'desc' => 'What is wasting your crawl budget'],
        ['slug' => 'ai-crawler-access-checker', 'title' => 'AI Crawler Access', 'desc' => 'Who can read your site: GPTBot, ClaudeBot, Gemini…'],
    ],
    'cta' => [
        'title' => 'A Bigger Crawling Problem?',
        'text' => 'We audit your site’s full crawlability: robots.txt, sitemaps, redirects and crawl budget',
    ],
    'card_title' => 'Robots.txt Tester',
    'card_desc' => 'Test your URLs against your robots.txt for each bot and see the rule that applies',
    'x_all_agents' => 'All (*)',
    'x_ph_custom_agent' => 'MyBot',
    'x_stat_urls' => 'URLs tested',
    'x_stat_blocked' => 'Blocked',
    'x_stat_groups' => 'Groups',
    'x_stat_warnings' => 'Warnings',
    'x_results_by_url' => 'Results by URL',
    'x_groups_rules' => 'Groups and rules',
    'x_syntax_warnings' => 'Syntax warnings',
    'x_parsed_content' => 'Parsed content',
];
