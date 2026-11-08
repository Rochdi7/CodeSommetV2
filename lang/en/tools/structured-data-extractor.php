<?php

return [
    'title' => 'Free Structured Data Extractor – JSON-LD | CodeSommet',
    'meta_description' => 'Free structured data extractor: pull JSON-LD, microdata and RDFa from any page and validate each schema.org entity for Google rich results.',
    'meta_keywords' => 'structured data,json-ld validator,schema.org checker,rich results,json-ld extractor,microdata,schema validator,structured data testing',
    'og_title' => 'Free Structured Data Extractor and Validator',
    'og_description' => 'JSON-LD, microdata, RDFa: extract and validate a page\'s structured data for Google rich results.',
    'twitter_description' => 'Extract and validate a page\'s JSON-LD and microdata for Google rich results.',

    'breadcrumb' => 'Structured Data',
    'h1' => 'Free Structured Data Extractor (JSON-LD)',
    'intro' => 'All the schema.org markup on a page, block by block and entity by entity, with the properties still missing to qualify for Google rich results.',
    'usage' => 'pages analyzed',

    'label_url' => 'Page URL',
    'label_code' => 'Or paste JSON-LD (or an HTML snippet containing the script tags)',
    'btn_submit' => 'Extract and validate',

    'how' => [
        'Enter a page URL, or paste the JSON-LD you are working on directly.',
        'Each block is checked (valid JSON, @context), then each entity is compared with the properties Google requires and recommends for its type.',
        'Fix the errors (which block rich results) first, then the recommendations, and test again.',
    ],
    'faq_intro' => 'Rich results, schema.org types and common errors',
    'faq' => [
        ['q' => 'What is the difference between JSON-LD, microdata and RDFa?', 'a' => 'They are three syntaxes for the same schema.org vocabulary. JSON-LD is a <script> block independent of the HTML, recommended by Google; microdata (itemscope, itemprop) and RDFa (typeof, property) are written inside the tags. The tool validates JSON-LD and flags the presence of the other two.'],
        ['q' => 'What is a “required” or “recommended” property?', 'a' => 'For each rich result type (Article, Product, FAQ, Event…), Google publishes the properties without which the result is not eligible (required) and those that improve it (recommended). A missing required property is an error; a missing recommended one is a warning.'],
        ['q' => 'Why is my block “invalid JSON”?', 'a' => 'The usual causes: a comma after the last item, single quotes instead of double quotes, a comment, or unescaped HTML inside a value. The tool tells you whether a trailing comma or a comment is enough to explain the error.'],
        ['q' => 'Does valid markup guarantee a rich result?', 'a' => 'No. It makes the page eligible. Google then decides based on page quality, consistency between the markup and the visible content, and its own rules (self-serving reviews, for example, are no longer displayed).'],
        ['q' => 'Should I use one block or several?', 'a' => 'Both work. A single block with @graph lets you link entities together (WebSite → Organization → WebPage → Article) through @id, which Google and AI engines make increasingly good use of.'],
        ['q' => 'Which types are checked?', 'a' => 'Article and its variants, Product and Offer, Organization, LocalBusiness and its subtypes, FAQPage, BreadcrumbList, WebSite, WebPage, Person, Event, Recipe, VideoObject, HowTo, JobPosting, Review, AggregateRating, SoftwareApplication, Service, Course, ImageObject… Other types are extracted but only checked for format.'],
    ],
    'related' => [
        ['slug' => 'schema-generator', 'title' => 'Schema Generator', 'desc' => 'Create valid JSON-LD for your pages'],
        ['slug' => 'faq-schema-generator', 'title' => 'FAQ Schema Generator', 'desc' => 'Ready-to-paste FAQPage markup'],
        ['slug' => 'meta-extractor', 'title' => 'Metadata Extractor', 'desc' => 'Titles, descriptions and canonicals in bulk'],
    ],
    'cta' => [
        'title' => 'Need Complete Markup Across Your Whole Site?',
        'text' => 'We design a consistent schema.org graph (organization, pages, articles, products) for rich results and AI engines',
    ],
    'card_title' => 'Structured Data Validator',
    'card_desc' => 'Extract and validate a page\'s JSON-LD: required and recommended properties by type',
    'x_jsonld_blocks' => 'JSON-LD blocks',
    'x_stat_entities' => 'Entities',
    'x_stat_errors' => 'Errors',
    'x_stat_warnings' => 'Warnings',
    'x_detected_entities' => 'Detected entities',
];
