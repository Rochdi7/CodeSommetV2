<?php

return [
    'title' => 'Unix Timestamp Converter - Epoch to Date | CodeSommet',
    'meta_description' => 'Convert a Unix timestamp to a readable date and a date to a timestamp: seconds, milliseconds, ISO 8601 and any time zone. Free, works in batches.',
    'meta_keywords' => 'unix timestamp converter,epoch converter,timestamp to date,date to timestamp,unix time,epoch to date,current unix timestamp',
    'og_title' => 'Unix Timestamp Converter - Epoch to Date and Back',
    'og_description' => 'Unix timestamp to date and date to timestamp, in seconds or milliseconds, in the time zone of your choice.',
    'twitter_description' => 'Unix timestamp to a readable date, and back, in one click.',

    'breadcrumb' => 'Unix Timestamp Converter',
    'h1' => 'Unix Timestamp Converter: Epoch to Date and Back',
    'intro' => 'Paste one or more Unix timestamps to get the matching date, or dates to get their timestamp. Seconds, milliseconds and microseconds are detected automatically.',
    'usage' => 'dates converted',

    'x_now' => 'Current Unix timestamp (seconds)',
    'btn_insert_now' => 'Insert current timestamp',
    'label_input' => 'Timestamps or dates (one per line)',
    'label_unit' => 'Timestamp unit',
    'unit_auto' => 'Auto-detect',
    'unit_s' => 'Seconds',
    'unit_ms' => 'Milliseconds',
    'unit_us' => 'Microseconds',
    'unit_ns' => 'Nanoseconds',
    'label_zone' => 'Display time zone',
    'zone_local' => 'This device\'s time zone',
    'zone_casablanca' => 'Casablanca',
    'zone_paris' => 'Paris',
    'zone_london' => 'London',
    'zone_new_york' => 'New York',
    'zone_toronto' => 'Toronto, Montreal',
    'zone_los_angeles' => 'Los Angeles',
    'zone_dubai' => 'Dubai',
    'btn_submit' => 'Convert',

    'how' => [
        'Paste a Unix timestamp (for example 1764671400) or a date (2026-12-02 10:30), one value per line.',
        'Keep unit auto-detection or force seconds, milliseconds, microseconds or nanoseconds, then pick the time zone.',
        'Read the ISO 8601 date, the date in your chosen time zone and how long ago it was, then copy or export the table.',
    ],
    'faq_intro' => 'Understand and convert Unix time',
    'faq' => [
        ['q' => 'What is a Unix timestamp?', 'a' => 'It is the number of seconds elapsed since January 1, 1970 at 00:00:00 UTC (the Unix "epoch"). It identifies one exact instant, the same everywhere in the world, which is why databases, APIs and log files favor it.'],
        ['q' => 'How do I convert a timestamp to a date?', 'a' => 'Paste the timestamp into the field and click "Convert". The tool shows the ISO 8601 date in UTC, the full date in your chosen time zone and how far it is from now.'],
        ['q' => 'Is my timestamp in seconds or milliseconds?', 'a' => 'A current timestamp in seconds has 10 digits, in milliseconds 13 digits (JavaScript, Java), in microseconds 16. Auto-detection relies on that length; you can also force the unit.'],
        ['q' => 'How do I get the timestamp of a date?', 'a' => 'Type the date, for example 2026-12-02T10:30:00Z (UTC) or 2026-12-02 10:30 (your device\'s time). The timestamp in seconds and milliseconds appears in the table.'],
        ['q' => 'Does a timestamp depend on the time zone?', 'a' => 'No: a timestamp is always counted in UTC. Only the displayed date changes with the time zone. The same timestamp is, for example, 5:30 AM in New York and 10:30 AM in London.'],
        ['q' => 'What is the year 2038 problem?', 'a' => 'Systems that store timestamps as a signed 32-bit integer cannot go past 2147483647, which is January 19, 2038 at 03:14:07 UTC. Modern systems use 64 bits and are not affected.'],
    ],
    'related' => [
        ['slug' => 'json-formatter', 'title' => 'JSON Formatter', 'desc' => 'Indent and validate API responses'],
        ['slug' => 'base64-encoder', 'title' => 'Base64 Encoder Decoder', 'desc' => 'Encode and decode text in Base64'],
        ['slug' => 'url-encoder', 'title' => 'URL Encoder Decoder', 'desc' => 'Encode special characters in a URL'],
    ],
    'cta' => [
        'title' => 'A Web Application to Build?',
        'text' => 'We design reliable web apps and APIs, from specifications to production',
    ],
    'card_title' => 'Unix Timestamp Converter',
    'card_desc' => 'Unix timestamp to a readable date and date to timestamp, in seconds or milliseconds',

    'x_table_title' => 'Conversions',
    'x_table_note' => 'A date without a time zone (e.g. 2026-12-02 10:30) is read in this device\'s time zone; add "Z" for UTC.',
];
