<?php

return [
    'title' => 'WebP Converter - WebP to JPG/PNG, PNG to WebP | CodeSommet',
    'meta_description' => 'Free WebP converter: WebP to JPG, WebP to PNG, PNG or JPG to WebP. Batch conversion in your browser, no sign-up and no upload.',
    'meta_keywords' => 'webp to jpg,webp to png,png to webp,jpg to webp,webp converter,convert webp,webp to jpeg',
    'og_title' => 'WebP Converter - WebP to JPG or PNG, PNG to WebP',
    'og_description' => 'Convert WebP images to JPG or PNG, or JPG and PNG to WebP, in batches and without uploading them to a server.',
    'twitter_description' => 'WebP to JPG or PNG, PNG and JPG to WebP: free, private batch conversion.',

    'breadcrumb' => 'WebP Converter',
    'h1' => 'WebP Converter: WebP to JPG or PNG, JPG to WebP',
    'intro' => 'A WebP image your software won\'t open? Convert it to JPG or PNG. A slow website? Turn your JPGs and PNGs into WebP. Up to 50 images at once, without leaving your browser.',
    'usage' => 'images converted',

    'label_files' => 'Images (WebP, JPG, PNG, GIF, BMP or AVIF)',
    'label_format' => 'Convert to',
    'fmt_jpg' => 'JPG (works everywhere)',
    'fmt_png' => 'PNG (lossless, transparency)',
    'fmt_webp' => 'WebP (lighter for the web)',
    'label_quality' => 'JPG / WebP quality',
    'q_75' => '75% (smaller)',
    'q_85' => '85% (balanced)',
    'q_92' => '92% (high quality)',
    'q_100' => '100% (maximum)',
    'label_bg' => 'Background for transparent areas (JPG)',
    'btn_submit' => 'Convert images',

    'how' => [
        'Select one or more images: WebP, JPG, PNG, GIF, BMP or AVIF.',
        'Pick the output format: JPG or PNG to open a WebP anywhere, WebP to make a website\'s images lighter.',
        'Download each converted image. Conversion happens in your browser: your files are never uploaded.',
    ],
    'faq_intro' => 'Switch image formats without losing quality',
    'faq' => [
        ['q' => 'How do I convert a WebP image to JPG?', 'a' => 'Select your WebP file, keep "JPG" as the output format and click "Convert images". The JPG is ready to download in seconds, with the same file name.'],
        ['q' => 'Should I convert WebP to JPG or PNG?', 'a' => 'Pick JPG for a photo: the file stays small and opens everywhere. Pick PNG for a logo, a screenshot or an image with transparency: the conversion is lossless and keeps the transparent background.'],
        ['q' => 'Why convert my JPG or PNG images to WebP?', 'a' => 'At the same visual quality, a WebP is usually 25 to 35% smaller than a JPG, and much smaller than a PNG. Lighter images load faster, improve Core Web Vitals and help your SEO.'],
        ['q' => 'Are my images uploaded to a server?', 'a' => 'No. Conversion uses your browser\'s own engine: images never leave your device and are not stored. EXIF metadata, including GPS location, is not copied into the converted file.'],
        ['q' => 'What happens to transparent areas in a JPG?', 'a' => 'JPG does not support transparency: transparent areas are filled with the background color you choose (white by default). To keep transparency, convert to PNG or WebP.'],
        ['q' => 'Does WebP conversion work in every browser?', 'a' => 'Chrome, Edge, Firefox and Opera can create WebP files. Safari can read WebP but cannot always create it: if a message says so, use another browser for that conversion. Conversion to JPG and PNG works everywhere.'],
    ],
    'related' => [
        ['slug' => 'image-compressor', 'title' => 'Image Compressor', 'desc' => 'Shrink image file size with no visible loss'],
        ['slug' => 'svg-to-png', 'title' => 'SVG to PNG Converter', 'desc' => 'Turn an SVG into a high-resolution PNG'],
        ['slug' => 'image-compression-analyzer', 'title' => 'Image Compression Analyzer', 'desc' => 'Find the heaviest images on a page'],
    ],
    'cta' => [
        'title' => 'Is Your Site Slowed Down by Its Images?',
        'text' => 'We optimize your images, code and hosting for a fast website that Google rates well',
    ],
    'card_title' => 'WebP Converter',
    'card_desc' => 'WebP to JPG or PNG, JPG and PNG to WebP: batch conversion with no file upload',

    'x_picked_none' => 'No file selected. Images stay on your device.',
    'x_stat_count' => 'Images converted',
    'x_stat_before' => 'Original size',
    'x_stat_after' => 'Converted size',
    'x_stat_diff' => 'Difference',
    'x_table_title' => 'Converted images',
    'x_table_note' => 'EXIF metadata (including GPS location) is not copied into the converted files.',
];
