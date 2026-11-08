<?php

return [
    'title' => 'Free Invisible Character Remover | CodeSommet',
    'meta_description' => 'Free invisible character remover: detect and strip zero-width characters, direction marks and non-breaking spaces from text. Detailed report, 100% local.',
    'meta_keywords' => 'invisible characters,zero width space,non-breaking space,clean text,hidden characters,u+200b,copy paste text',
    'og_title' => 'Free Invisible Character Remover | CodeSommet',
    'og_description' => 'Find and remove the invisible characters that disrupt your titles, tags and copy-pasted content.',
    'twitter_description' => 'Detect and remove invisible characters from text, right in your browser.',

    'breadcrumb' => 'Invisible Characters',
    'h1' => 'Free Invisible Character Remover',
    'intro' => 'Text copied from a word processor, a messaging app or an online tool can contain invisible characters that break searches, title tags or layouts. Spot them and clean them up.',
    'usage' => 'texts cleaned',

    'label_input' => 'Text to check',
    'opt_spaces' => 'Replace special spaces (non-breaking, thin…) with regular spaces',
    'opt_collapse' => 'Collapse multiple spaces',
    'opt_quotes' => 'Straighten curly quotes and apostrophes',
    'opt_ellipsis' => 'Replace “…” with “...”',
    'btn_submit' => 'Analyze and clean',

    'how' => [
        'Paste your text: titles, meta descriptions, articles, lists.',
        'Choose the optional normalizations (spaces, quotes, ellipses).',
        'Review the report by character type, then copy the cleaned text.',
    ],
    'faq_intro' => 'Understanding invisible characters',
    'faq' => [
        ['q' => 'Which characters are always removed?', 'a' => 'Zero-width spaces (U+200B to U+200D, U+2060, U+FEFF), direction marks and controls (U+200E, U+200F, U+202A to U+202E, U+2066 to U+2069), the soft hyphen (U+00AD) and Unicode tag characters (U+E0000 to U+E007F). They are not displayed but they change the text.'],
        ['q' => 'Why is this a problem for SEO?', 'a' => 'An invisible character in a title tag, a URL or a keyword creates a different string from the one expected: failed internal searches, apparent duplicates, unexpected display in search results.'],
        ['q' => 'Are emojis preserved?', 'a' => 'Yes. The zero-width joiner (U+200D) that makes up some emojis is kept when it sits between two emojis, and variation selectors are left untouched.'],
        ['q' => 'Does this tool make text “undetectable”?', 'a' => 'No. It cleans up technical characters; it does not change the style or vocabulary of a text and does not claim to hide where it came from.'],
        ['q' => 'What is an invisible character?', 'a' => 'An invisible character is a Unicode character that shows nothing on screen but remains in the text: zero-width space, direction mark, non-breaking space or soft hyphen. They often come in through copy-paste from a word processor, a PDF, a website or a writing tool, and can break a search, a URL or a tag without you noticing. This tool finds them, lists them and removes them.'],
    ],
    'related' => [
        ['slug' => 'word-counter', 'title' => 'Word Counter', 'desc' => 'Words, characters and reading time'],
        ['slug' => 'text-editor', 'title' => 'Line-by-Line Text Editor', 'desc' => 'Deduplicate, sort and filter your lists'],
        ['slug' => 'serp-snippet-preview', 'title' => 'SERP Preview', 'desc' => 'Preview your title and description in Google'],
    ],
    'cta' => [
        'title' => 'Content to Clean Up at Scale?',
        'text' => 'We set up clean publishing pipelines, from copywriting all the way to SEO tags',
    ],
    'card_title' => 'Invisible Character Remover',
    'card_desc' => 'Find and remove zero-width spaces, direction controls and non-breaking spaces',
    'x_0_caractere' => '0 characters',
    'x_collez_titre_meta_description_ou' => 'Paste a title, a meta description or an article…',
    'x_normalisations_facultatives' => 'Optional normalizations',
    'x_caracteres_invisibles' => 'Invisible characters',
    'x_espaces_speciaux' => 'Special spaces',
    'x_autres_normalisations' => 'Other normalizations',
    'x_longueur_finale' => 'Final length',
    'x_texte_origine_caracteres_surlignes' => 'Original text (highlighted characters)',
    'x_texte_nettoye' => 'Cleaned text',
    'x_caracteres_trouves' => 'Characters found',
];
