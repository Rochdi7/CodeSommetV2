<?php

return [
    'title' => 'HEX to RGB Converter - Color Code Converter | CodeSommet',
    'meta_description' => 'Convert HEX color codes to RGB and back, with HSL, CMYK and WCAG contrast. Several colors at once, built-in color picker. Free.',
    'meta_keywords' => 'hex to rgb,rgb to hex,hex to rgb converter,color code converter,hex color code,rgb color code,hsl,cmyk',
    'og_title' => 'HEX to RGB Converter - HSL, CMYK and Contrast',
    'og_description' => 'HEX color codes to RGB, RGB to HEX, plus HSL, CMYK and the WCAG contrast of white and black text.',
    'twitter_description' => 'HEX to RGB, RGB to HEX, HSL and CMYK in one click.',

    'breadcrumb' => 'HEX to RGB',
    'h1' => 'HEX to RGB Converter (and RGB to HEX)',
    'intro' => 'Paste one or more color codes in HEX, RGB or HSL: get every notation you need for CSS and print, plus the contrast of white and black text on that color.',
    'usage' => 'colors converted',

    'label_input' => 'Color codes (one per line)',
    'label_picker' => 'Add with the picker',
    'x_formats' => 'Accepted formats: #RGB, #RRGGBB, #RRGGBBAA, rgb(), rgba(), hsl(), hsla() or "255, 128, 0".',
    'btn_submit' => 'Convert colors',

    'how' => [
        'Paste your color codes, one per line, or pick a color with the picker.',
        'Click "Convert colors": each color is translated to HEX, RGB, HSL and CMYK.',
        'Check the WCAG contrast of white and black text on each color, then copy or export the table.',
    ],
    'faq_intro' => 'Switch between color notations',
    'faq' => [
        ['q' => 'How do I convert a HEX code to RGB?', 'a' => 'A HEX code such as #00AEEF holds three hexadecimal pairs: 00 for red, AE for green, EF for blue. Converted to decimal they give rgb(0, 174, 239). Paste the code into the tool to get the conversion instantly.'],
        ['q' => 'How do I convert RGB to HEX?', 'a' => 'Each value from 0 to 255 is written as two hexadecimal digits: rgb(255, 128, 0) becomes #FF8000. Just paste rgb(255, 128, 0) or "255, 128, 0" into the field.'],
        ['q' => 'What is an 8-character HEX code?', 'a' => 'The last two characters set the opacity: #FF000080 is red at 50% opacity, the same as rgba(255, 0, 0, 0.5). All modern browsers understand it.'],
        ['q' => 'When should I use HSL instead of RGB?', 'a' => 'HSL (hue, saturation, lightness) is more intuitive for building variants: keep the hue and change the lightness to get a lighter or darker version of a brand color.'],
        ['q' => 'Is the CMYK value good enough for print?', 'a' => 'It is an indicative mathematical conversion. For accurate print, ask your printer which color profile to use: real CMYK values depend on the paper and the press.'],
        ['q' => 'What do the AA and AAA badges mean?', 'a' => 'They are the contrast levels of the WCAG accessibility guidelines. A ratio of at least 4.5:1 (AA) is required for normal text, 3:1 for large text, and 7:1 for AAA. The tool shows whether white or black text stays readable on the color.'],
    ],
    'related' => [
        ['slug' => 'color-palette-generator', 'title' => 'Color Palette Generator', 'desc' => 'Extract an image\'s palette as HEX codes'],
        ['slug' => 'svg-to-png', 'title' => 'SVG to PNG Converter', 'desc' => 'Export SVG logos as high-resolution PNG'],
        ['slug' => 'css-minifier', 'title' => 'CSS Minifier', 'desc' => 'Make your stylesheets lighter'],
    ],
    'cta' => [
        'title' => 'A Brand Guide to Apply to Your Website?',
        'text' => 'We design websites true to your visual identity, accessible and fast',
    ],
    'card_title' => 'HEX to RGB Converter',
    'card_desc' => 'HEX, RGB, HSL and CMYK color codes, with WCAG text contrast',

    'x_table_title' => 'Converted colors',
    'x_table_note' => 'Contrast: WCAG ratio of white text, then black text, on the color (AA ≥ 4.5, AAA ≥ 7).',
];
