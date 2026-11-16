<?php

return [
    'title' => 'Free Googlebot Simulator - Bot Page Viewer | CodeSommet',
    'meta_description' => 'Free Googlebot simulator: load a page as Googlebot, Bingbot, GPTBot or ClaudeBot and compare it to a browser: status, redirects, cloaking. Try it.',
    'meta_keywords' => 'bot viewer,view as googlebot,fetch as google,googlebot user-agent,cloaking checker,gptbot test,page as seen by bots,waf blocking googlebot',
    'og_title' => 'Free Bot Viewer - See Your Page as Googlebot, Bingbot and AI Bots',
    'og_description' => 'Compare what Googlebot, Bingbot, GPTBot or Facebook receive with what a browser receives: status, redirects, title, words, links. Detect cloaking and blocking.',
    'twitter_description' => 'Your page as seen by Googlebot, Bingbot, GPTBot: compare it with a browser and detect cloaking and blocking.',

    'breadcrumb' => 'Bot Viewer',
    'h1' => 'Free Googlebot Simulator: See Your Page as a Bot',
    'intro' => 'Does your server send Googlebot the same response as a visitor? Load the page with each bot\'s User-Agent and compare status, redirects, title, content and links.',
    'usage' => 'pages compared',

    'label_url' => 'Page URL',
    'label_bots' => 'Bots to compare with the browser (4 max.)',
    'btn_submit' => 'Compare responses',

    'how' => [
        'Enter the URL to test and select up to four bots: Googlebot smartphone and desktop, Bingbot, GPTBot, ClaudeBot, PerplexityBot, Facebook or curl.',
        'We load the page once per User-Agent (following redirects) and once with a reference browser.',
        'Every difference is flagged: status, final URL, title, canonical, robots directives, amount of text, links. Major gaps are marked as suspicious.',
    ],
    'faq_intro' => 'Cloaking, firewalls and differential rendering',
    'faq' => [
        ['q' => 'What is cloaking?', 'a' => 'Serving search engines different content from what visitors see. It violates Google\'s policies and can lead to a manual action. It is often unintentional: a firewall blocking bots, a geo redirect, an A/B test or a consent page served based on the User-Agent.'],
        ['q' => 'My site returns 403 or 503 to Googlebot: is that serious?', 'a' => 'Yes: Google can no longer crawl the page and eventually deindexes it. This is typical of a misconfigured anti-bot protection (Cloudflare, Imperva, WAF rules). Explicitly allow search engine bots, verified through reverse DNS, not just by User-Agent.'],
        ['q' => 'Do bots run JavaScript?', 'a' => 'Googlebot and Bingbot render pages in a headless browser, but with a delay and with limits. AI bots (GPTBot, ClaudeBot, PerplexityBot) usually read the raw HTML. This tool compares the raw HTML: if the content is not there, AI bots do not see it.'],
        ['q' => 'Why is the reference browser Chrome on Windows?', 'a' => 'It is the most common profile. Differences with Googlebot\'s mobile versions can be legitimate (responsive site), but the title, canonical and robots directives must stay identical.'],
        ['q' => 'What does “slightly different text” mean?', 'a' => 'The visible text differs by less than 10%: usually a date, a counter, a session ID or a cookie banner. With no other gap, it is not a sign of cloaking.'],
        ['q' => 'Does the tool pretend to be Google?', 'a' => 'It only sends the User-Agent string; it does not spoof Google\'s IP addresses or its DNS verification. A site that checks the IP may therefore respond differently to the real Googlebot. The results reflect User-Agent-based rules, the most common cause of differences.'],
    ],
    'related' => [
        ['slug' => 'redirect-checker', 'title' => 'Redirect Checker', 'desc' => 'Follow the complete redirect chain'],
        ['slug' => 'security-headers-checker', 'title' => 'HTTP Security Headers', 'desc' => 'A to F grade and fixes to apply'],
        ['slug' => 'ai-crawler-access-checker', 'title' => 'AI Crawler Access', 'desc' => 'What robots.txt allows AI bots to do'],
    ],
    'cta' => [
        'title' => 'A Firewall Blocking Search Engines?',
        'text' => 'We configure CDN, WAF and server rendering so every useful bot sees exactly your content',
    ],
    'card_title' => 'Bot Viewer',
    'card_desc' => 'Your page as seen by Googlebot, Bingbot, GPTBot… compared to a browser: cloaking and blocking',
    'x_googlebot_ordinateur' => 'Googlebot desktop',
    'x_comparaison' => 'Comparison',
    'x_texte_recu_par_chaque_robot' => 'Text received by each bot',
    'x_robot' => 'Bot',
];
