<?php

return [
    'title' => 'Free Security Headers Checker – A to F Grade | CodeSommet',
    'meta_description' => 'Free security headers checker: scan HSTS, CSP, X-Frame-Options and cookies, get an A to F grade and the exact fixes to apply. Test your site now.',
    'meta_keywords' => 'security headers,security headers checker,hsts,content security policy,x-frame-options,referrer-policy,website security check,csp checker,http headers',
    'og_title' => 'Free HTTP Security Headers Checker – A to F Grade',
    'og_description' => 'Test your site’s HSTS, CSP, X-Frame-Options, Referrer-Policy, Permissions-Policy and cookie attributes, with ready-to-copy fixes.',
    'twitter_description' => 'Test your site’s HTTP security headers and get an A–F grade with the fixes.',

    'breadcrumb' => 'Security Headers',
    'h1' => 'Free Security Headers Checker (A to F Grade)',
    'intro' => 'One request, an A–F grade and the list of missing or misconfigured HTTP headers — each with the exact line to add to your server.',
    'usage' => 'sites analyzed',

    'label_url' => 'Page URL',
    'btn_submit' => 'Analyze headers',

    'how' => [
        'Enter the URL of your homepage (or any page: headers can vary from page to page).',
        'We send a request and grade each security header against OWASP and MDN recommendations.',
        'Copy the suggested directives into your server or CDN configuration, then run the test again.',
    ],
    'faq_intro' => 'Why these headers matter, for security and for SEO',
    'faq' => [
        ['q' => 'Do security headers affect SEO?', 'a' => 'Indirectly. HTTPS is a ranking signal, and HSTS ensures it is always used. A site compromised by XSS or clickjacking can be flagged as dangerous by Google Safe Browsing, which makes traffic drop. These headers are also part of the trust audits (E-E-A-T) run by agencies and buyers.'],
        ['q' => 'What is Strict-Transport-Security (HSTS)?', 'a' => 'It tells the browser to use only HTTPS for this domain for a set period. Without it, a visitor’s first request can go out over HTTP and be intercepted. A one-year duration (max-age=31536000) with includeSubDomains is the standard.'],
        ['q' => 'How do I deploy a Content-Security-Policy without breaking everything?', 'a' => 'Start in Content-Security-Policy-Report-Only mode with a report-uri or report-to: the browser reports violations without blocking anything. Adjust the policy until no more reports come in, then switch to Content-Security-Policy. Replace \'unsafe-inline\' with nonces or hashes.'],
        ['q' => 'X-Frame-Options or frame-ancestors?', 'a' => 'Both protect against clickjacking. frame-ancestors (in the CSP) is the current standard and lets you allow specific domains; X-Frame-Options is still useful for older browsers. Declaring both is fine.'],
        ['q' => 'Why flag the Server or X-Powered-By header?', 'a' => 'They reveal the software and its version (nginx/1.18, PHP/8.1…), which makes it easier to look up known vulnerabilities. Hiding them fixes nothing but reduces your exposure.'],
        ['q' => 'Does the grade apply to the whole site?', 'a' => 'No, to the tested page. Headers are often set globally, but a CDN, a subfolder or an application can change them. Test your typical pages: homepage, login, API, pages served by another service.'],
    ],
    'related' => [
        ['slug' => 'ssl-certificate-checker', 'title' => 'SSL Certificate Checker', 'desc' => 'Validity, expiration and chain of your certificate'],
        ['slug' => 'domain-health-checker', 'title' => 'Domain Health', 'desc' => 'HTTPS, robots.txt, sitemap and technical basics'],
        ['slug' => 'website-readiness-checker', 'title' => 'Is Your Site Launch-Ready?', 'desc' => 'Technical checklist before going live'],
    ],
    'cta' => [
        'title' => 'Need to Secure Your Infrastructure?',
        'text' => 'We configure HTTPS, CSP, headers and CDNs for fast, protected websites',
    ],
    'card_title' => 'HTTP Security Headers',
    'card_desc' => 'A–F grade for HSTS, CSP, X-Frame-Options, Referrer-Policy and cookies, with the fixes',
    'x_count_pass' => 'Passed',
    'x_count_warn' => 'To improve',
    'x_count_fail' => 'Failed',
    'x_checks' => 'Checks',
    'x_received_headers' => 'Response headers received',
];
