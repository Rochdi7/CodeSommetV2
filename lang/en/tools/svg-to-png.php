<?php

return [
    'title' => 'SVG to PNG Converter - Free, High Resolution | CodeSommet',
    'meta_description' => 'Convert SVG to high-resolution PNG (2x, 4x, 8x or an exact pixel width) and keep the transparent background. Also to JPG or WebP. Free and private.',
    'meta_keywords' => 'svg to png,convert svg to png,svg to png converter,svg to jpg,export svg as png,high resolution svg to png',
    'og_title' => 'SVG to PNG Converter - High Resolution, Transparent Background',
    'og_description' => 'Turn SVG files or code into a sharp PNG at the exact size you need, with a transparent background, without uploading anything.',
    'twitter_description' => 'High-resolution SVG to PNG with transparency kept, right in your browser.',

    'breadcrumb' => 'SVG to PNG',
    'h1' => 'SVG to PNG Converter, High Resolution',
    'intro' => 'Need an SVG logo or icon in a document, on social media or in software that can\'t read SVG? Convert it to a sharp PNG at the exact size you want, with its transparent background.',
    'usage' => 'SVGs converted',

    'label_files' => 'SVG files',
    'label_code' => 'Or paste SVG code',
    'label_scale' => 'Scale',
    'scale_1' => '1x (original size)',
    'scale_2' => '2x (Retina screens)',
    'scale_4' => '4x (print)',
    'scale_8' => '8x (very large)',
    'label_width' => 'Or exact width (px)',
    'ph_width' => 'e.g. 1200',
    'label_format' => 'Output format',
    'opt_transparent' => 'Keep transparent background (PNG, WebP)',
    'label_bg' => 'Background color',
    'btn_submit' => 'Convert to PNG',

    'how' => [
        'Pick one or more SVG files, or paste the SVG code directly.',
        'Set the size: a scale factor (2x for Retina screens, 4x for print) or an exact width in pixels.',
        'Download the PNG. Rendering happens in your browser: your files are never uploaded.',
    ],
    'faq_intro' => 'From vector to a sharp PNG image',
    'faq' => [
        ['q' => 'How do I convert an SVG to PNG?', 'a' => 'Pick your SVG file (or paste its code), choose the size you want and click "Convert to PNG". A preview appears and the PNG is ready to download.'],
        ['q' => 'Will the PNG be blurry?', 'a' => 'No: SVG is a vector format, so it is redrawn at the requested size before export. Choose 2x or 4x, or an exact width, to get a perfectly sharp PNG even at large sizes.'],
        ['q' => 'Is the transparent background kept?', 'a' => 'Yes, in PNG and WebP as long as "Keep transparent background" is checked. Uncheck it to add a background color. JPG does not support transparency, so its background is always filled.'],
        ['q' => 'Why does my SVG render wrong or without text?', 'a' => 'An SVG that loads web fonts, images or external stylesheets cannot embed them during conversion. Convert the text to outlines or embed images as base64 inside the SVG before converting.'],
        ['q' => 'What is the maximum export size?', 'a' => 'Up to 8,192 pixels per side. Beyond that, the image is automatically scaled down to this limit while keeping its proportions.'],
        ['q' => 'Should I use SVG or PNG on a website?', 'a' => 'For logos and icons, keep SVG on your site: it is light and sharp on every screen. PNG is still useful where SVG is not accepted: social networks, emails, office documents or older favicons.'],
    ],
    'related' => [
        ['slug' => 'webp-converter', 'title' => 'WebP Converter', 'desc' => 'WebP to JPG or PNG, and JPG or PNG to WebP'],
        ['slug' => 'image-compressor', 'title' => 'Image Compressor', 'desc' => 'Shrink your PNG and JPG files'],
        ['slug' => 'hex-to-rgb', 'title' => 'HEX to RGB Converter', 'desc' => 'Convert the color codes of your visuals'],
    ],
    'cta' => [
        'title' => 'A Brand Identity to Bring Online?',
        'text' => 'We build your logos and visuals into a fast website that looks sharp on every screen and ranks well',
    ],
    'card_title' => 'SVG to PNG Converter',
    'card_desc' => 'Turn an SVG into a high-resolution PNG, transparent background kept',

    'x_table_title' => 'Converted files',
    'x_table_note' => 'Fonts, images and styles external to the SVG are not loaded: convert text to outlines before converting.',
];
