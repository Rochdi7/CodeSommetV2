<?php

return [
    'title' => 'URL Encoder / Decoder - Free Online Tool | CodeSommet',
    'meta_description' => 'Encode or decode a URL online: spaces, accents and special characters to %XX (URL encode / URL decode), with query parameters broken down. Free, private.',
    'meta_keywords' => 'url encoder,url decoder,url encode,url decode,urlencode,percent encoding,encode url online,decode url online',
    'og_title' => 'URL Encoder / Decoder - URL Encode and Decode Online',
    'og_description' => 'Encode the spaces, accents and special characters of a URL, or decode an unreadable URL and read its parameters.',
    'twitter_description' => 'URL encode and URL decode online, with query parameters broken down.',

    'breadcrumb' => 'URL Encoder Decoder',
    'h1' => 'URL Encoder / Decoder Online',
    'intro' => 'A URL full of %C3%A9 and %20 to read, or a parameter with spaces and special characters to put in a link? Encode or decode in one click and read every URL parameter in plain text.',
    'usage' => 'URLs encoded or decoded',

    'label_input' => 'Text or URL',
    'label_mode' => 'Operation',
    'mode_component' => 'Encode a parameter (encodeURIComponent)',
    'mode_full' => 'Encode a full URL (encodeURI)',
    'mode_decode' => 'Decode (URL decode)',
    'btn_swap' => 'Reuse the result',
    'opt_lines' => 'Process each line separately',
    'opt_plus' => 'Spaces as "+" (HTML forms)',
    'btn_submit' => 'Encode / decode',

    'how' => [
        'Paste the text to encode or the URL to decode.',
        'Pick the operation: encode a parameter value, encode a full URL or decode.',
        'Copy the result. If it is a URL, its parameters are shown decoded in a table.',
    ],
    'faq_intro' => 'Understand URL encoding',
    'faq' => [
        ['q' => 'What is URL encoding?', 'a' => 'A URL may only contain a limited set of characters. Others (accents, spaces, &, ?, #…) are replaced by "%" followed by their hexadecimal UTF-8 code: a space becomes %20 and "é" becomes %C3%A9. It is also called percent-encoding.'],
        ['q' => 'What is the difference between encoding a parameter and a full URL?', 'a' => 'Encoding a parameter (encodeURIComponent) also converts the characters that structure a URL, such as / ? & = : that is what you need for a value placed after "=". Encoding a full URL (encodeURI) keeps them so the address still works.'],
        ['q' => 'Why do spaces sometimes become "+"?', 'a' => 'HTML forms submitted with GET encode a space as "+" rather than %20. Check "Spaces as +" to produce that format, or to correctly decode a URL that came from a form.'],
        ['q' => 'How do I decode an unreadable URL?', 'a' => 'Paste the URL, choose "Decode" and run the tool: %XX sequences turn back into readable characters and each parameter (utm_source, q, etc.) is shown in plain text in a table.'],
        ['q' => 'Should my website URLs contain special characters?', 'a' => 'Better not. A URL with accents works, but it shows up encoded when copied and is easy to mistype. For SEO, prefer lowercase slugs without accents, separated by hyphens.'],
        ['q' => 'Is my data sent to a server?', 'a' => 'No. Encoding and decoding happen in your browser: your URLs, which may contain tokens or personal data, never leave your computer.'],
    ],
    'related' => [
        ['slug' => 'base64-encoder', 'title' => 'Base64 Encoder Decoder', 'desc' => 'Encode and decode text in Base64'],
        ['slug' => 'url-slug-generator', 'title' => 'URL Slug Generator', 'desc' => 'Short URLs without accents or spaces'],
        ['slug' => 'utm-builder', 'title' => 'UTM Builder', 'desc' => 'Create trackable campaign links'],
    ],
    'cta' => [
        'title' => 'URLs to Restructure on Your Site?',
        'text' => 'We design clean URL structures, with proper redirects and no loss of rankings',
    ],
    'card_title' => 'URL Encoder Decoder',
    'card_desc' => 'URL encode and URL decode: special characters to %XX, readable parameters',

    'x_output' => 'Result',
];
