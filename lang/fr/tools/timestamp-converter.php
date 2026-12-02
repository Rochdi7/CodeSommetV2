<?php

return [
    'title' => 'Convertisseur Timestamp Unix en Date | CodeSommet',
    'meta_description' => 'Convertissez un timestamp Unix en date lisible et une date en timestamp : secondes, millisecondes, ISO 8601, fuseau horaire au choix. Gratuit, par lot.',
    'meta_keywords' => 'timestamp unix,convertisseur timestamp,timestamp en date,date en timestamp,epoch,unix time,convertir timestamp,timestamp actuel',
    'og_title' => 'Convertisseur Timestamp Unix - Timestamp en Date et Inversement',
    'og_description' => 'Timestamp Unix en date et date en timestamp, en secondes ou millisecondes, dans le fuseau horaire de votre choix.',
    'twitter_description' => 'Timestamp Unix en date lisible, et inversement, en un clic.',

    'breadcrumb' => 'Convertisseur Timestamp Unix',
    'h1' => 'Convertisseur Timestamp Unix en Date (et Inversement)',
    'intro' => 'Collez un ou plusieurs timestamps Unix pour obtenir la date correspondante, ou des dates pour obtenir leur timestamp. Secondes, millisecondes et microsecondes sont détectées automatiquement.',
    'usage' => 'dates converties',

    'x_now' => 'Timestamp Unix actuel (secondes)',
    'btn_insert_now' => 'Insérer le timestamp actuel',
    'label_input' => 'Timestamps ou dates (un par ligne)',
    'label_unit' => 'Unité des timestamps',
    'unit_auto' => 'Détection automatique',
    'unit_s' => 'Secondes',
    'unit_ms' => 'Millisecondes',
    'unit_us' => 'Microsecondes',
    'unit_ns' => 'Nanosecondes',
    'label_zone' => 'Fuseau horaire d\'affichage',
    'zone_local' => 'Fuseau de cet appareil',
    'zone_casablanca' => 'Casablanca',
    'zone_paris' => 'Paris',
    'zone_london' => 'Londres',
    'zone_new_york' => 'New York',
    'zone_toronto' => 'Toronto, Montréal',
    'zone_los_angeles' => 'Los Angeles',
    'zone_dubai' => 'Dubaï',
    'btn_submit' => 'Convertir',

    'how' => [
        'Collez un timestamp Unix (par exemple 1764671400) ou une date (2026-12-02 10:30), une valeur par ligne.',
        'Laissez la détection automatique de l\'unité ou imposez secondes, millisecondes, microsecondes ou nanosecondes, puis choisissez le fuseau horaire.',
        'Lisez la date ISO 8601, la date dans le fuseau choisi et l\'écart avec maintenant, puis copiez ou exportez le tableau.',
    ],
    'faq_intro' => 'Comprendre et convertir le temps Unix',
    'faq' => [
        ['q' => 'Qu\'est-ce qu\'un timestamp Unix ?', 'a' => 'C\'est le nombre de secondes écoulées depuis le 1er janvier 1970 à 00:00:00 UTC (l\'« epoch » Unix). Il désigne un instant précis, identique partout dans le monde, ce qui en fait le format de date préféré des bases de données, des API et des fichiers de logs.'],
        ['q' => 'Comment convertir un timestamp en date ?', 'a' => 'Collez le timestamp dans le champ puis cliquez sur « Convertir ». L\'outil affiche la date au format ISO 8601 en UTC, la date complète dans le fuseau choisi et l\'écart avec le moment présent.'],
        ['q' => 'Timestamp en secondes ou en millisecondes : comment savoir ?', 'a' => 'Un timestamp actuel en secondes compte 10 chiffres, en millisecondes 13 chiffres (JavaScript, Java), en microsecondes 16. La détection automatique se base sur cette longueur ; vous pouvez aussi imposer l\'unité.'],
        ['q' => 'Comment obtenir le timestamp d\'une date ?', 'a' => 'Saisissez la date, par exemple 2026-12-02T10:30:00Z (en UTC) ou 2026-12-02 10:30 (heure de votre appareil). Le timestamp en secondes et en millisecondes s\'affiche dans le tableau.'],
        ['q' => 'Le timestamp dépend-il du fuseau horaire ?', 'a' => 'Non : un timestamp est toujours compté en UTC. Seul l\'affichage de la date change selon le fuseau. Le même timestamp correspond par exemple à 11 h 30 à Casablanca et à 5 h 30 à New York.'],
        ['q' => 'Qu\'est-ce que le bug de l\'an 2038 ?', 'a' => 'Les systèmes qui stockent le timestamp sur un entier signé de 32 bits ne peuvent pas dépasser 2147483647, soit le 19 janvier 2038 à 03:14:07 UTC. Les systèmes modernes utilisent 64 bits et ne sont pas concernés.'],
    ],
    'related' => [
        ['slug' => 'json-formatter', 'title' => 'Formateur JSON', 'desc' => 'Indentez et validez les réponses d\'API'],
        ['slug' => 'base64-encoder', 'title' => 'Encodeur Décodeur Base64', 'desc' => 'Encodez et décodez du texte en Base64'],
        ['slug' => 'url-encoder', 'title' => 'Encodeur Décodeur URL', 'desc' => 'Encodez les caractères spéciaux d\'une URL'],
    ],
    'cta' => [
        'title' => 'Une Application Web à Développer ?',
        'text' => 'Nous concevons des applications et des API fiables, du cahier des charges à la mise en production',
    ],
    'card_title' => 'Convertisseur Timestamp Unix',
    'card_desc' => 'Timestamp Unix en date lisible et date en timestamp, en secondes ou millisecondes',

    'x_table_title' => 'Conversions',
    'x_table_note' => 'Une date sans fuseau (ex. 2026-12-02 10:30) est lue dans le fuseau de cet appareil ; ajoutez « Z » pour l\'heure UTC.',
];
