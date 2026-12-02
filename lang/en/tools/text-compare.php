<?php

return [
    'title' => 'Text Compare Tool - Free Online Diff Checker | CodeSommet',
    'meta_description' => 'Compare two texts and see every difference highlighted line by line or word by word: additions, deletions and a similarity score. Free and private.',
    'meta_keywords' => 'text compare,compare text,diff checker,compare two texts,text difference,online diff tool,compare documents',
    'og_title' => 'Text Compare - Find the Differences Between Two Texts',
    'og_description' => 'Paste two versions of a text and instantly spot every addition, deletion or change, line by line or word by word.',
    'twitter_description' => 'Compare two texts and see every difference highlighted, right in your browser.',

    'breadcrumb' => 'Text Compare',
    'h1' => 'Text Compare: Find the Differences Between Two Texts',
    'intro' => 'Paste the original and the edited version: the diff checker highlights deletions in red and additions in green, line by line or word by word, and gives you a similarity score.',
    'usage' => 'texts compared',

    'label_left' => 'Original text',
    'label_right' => 'Changed text',
    'ph_left' => 'Paste the first version here…',
    'ph_right' => 'Paste the second version here…',
    'label_mode' => 'Comparison level',
    'mode_line' => 'Line by line (code, lists, contracts)',
    'mode_word' => 'Word by word (articles, paragraphs)',
    'btn_swap' => 'Swap the two texts',
    'opt_case' => 'Ignore upper and lower case',
    'opt_space' => 'Ignore extra whitespace',
    'btn_submit' => 'Compare texts',

    'how' => [
        'Paste the original version on the left and the changed version on the right.',
        'Pick line-by-line comparison (code, lists) or word-by-word (writing), and ignore case or whitespace if needed.',
        'Read the highlighted differences, then copy the result or export it as CSV. Your texts never leave your browser.',
    ],
    'faq_intro' => 'Quickly find what changed between two versions',
    'faq' => [
        ['q' => 'How do I compare two texts online?', 'a' => 'Paste the first text into "Original text", the second into "Changed text", then click "Compare texts". Deletions are shown in red, additions in green, and identical parts stay uncolored.'],
        ['q' => 'What is the difference between line and word comparison?', 'a' => 'Line by line suits code, lists and config files: each line is compared as a whole, then the changed words are highlighted inside it. Word by word suits articles and paragraphs, where one reworded sentence should not mark the whole paragraph as changed.'],
        ['q' => 'Are my texts uploaded to a server?', 'a' => 'No. The comparison runs entirely in your browser: nothing is sent or stored. You can safely compare contracts, source code or confidential content.'],
        ['q' => 'How is the similarity score calculated?', 'a' => 'It is the share of identical lines (or words) across both texts: twice the number of shared items divided by the total of both versions. 100% means the texts are identical with the options you chose.'],
        ['q' => 'Can I compare two Word or PDF documents?', 'a' => 'Yes, by copying their text into the two fields. Formatting (bold, colors, images) is not compared, only the text content, which is enough to spot a changed clause or an added paragraph.'],
        ['q' => 'Does this tool detect duplicate content for SEO?', 'a' => 'It compares two texts you provide. To check whether two web pages are too similar, use our duplicate content checker, which fetches and compares the pages directly from their URLs.'],
    ],
    'related' => [
        ['slug' => 'duplicate-content-checker', 'title' => 'Duplicate Content Checker', 'desc' => 'Compare two web pages from their URLs'],
        ['slug' => 'word-counter', 'title' => 'Word and Character Counter', 'desc' => 'Words, characters and reading time of a text'],
        ['slug' => 'text-editor', 'title' => 'Online Text Editor', 'desc' => 'Sort, dedupe and clean lines of text'],
    ],
    'cta' => [
        'title' => 'Content to Review Across Your Whole Site?',
        'text' => 'We audit and rewrite your pages so they are unique, clear and rank well',
    ],
    'card_title' => 'Text Compare',
    'card_desc' => 'Spot every addition and deletion between two versions, line by line or word by word',

    'x_stat_added' => 'Additions',
    'x_stat_removed' => 'Deletions',
    'x_stat_same' => 'Unchanged',
    'x_stat_similarity' => 'Similarity',
    'x_diff_title' => 'Differences',
    'x_diff_legend' => 'Red: removed from the original. Green: added in the changed text. Numbers: line in each version.',
];
