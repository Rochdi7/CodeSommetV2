<?php

/*
 * EN dictionary for the tool report e-mail (POST /tools/report-email):
 * texts added by ToolReportController::withGoogleSpeed() and ToolReportSummary.
 * The tool findings themselves are covered by the other lang/en/api files.
 */

return [
    'exact' => [
        // ToolReportController::withGoogleSpeed()
        'Chargement rapide' => 'Fast loading',
        'chez vos vrais visiteurs' => 'for your real visitors',
        'lors du test mobile de Google' => 'in Google\'s mobile test',

        // ToolReportSummary (fallback fix title, metric labels and values)
        'À corriger' => 'To fix',
        'En erreur' => 'Failed',
        'Avertissements' => 'Warnings',
        'Contrôles effectués' => 'Checks run',
        'Points obtenus' => 'Points earned',
        'Nombre de mots' => 'Word count',
        'Liens internes' => 'Internal links',
        'Liens externes' => 'External links',
        'Oui' => 'Yes',
        'Non' => 'No',

        // ToolReportSummary strips HTML tags from the findings, so tool messages that
        // contain tags reach the e-mail mangled ("Ajoutez (1200×630 px)."): stripped
        // variants of those entries (EN values copied from audit/core/tools/tools-v2).
        'Gardez une seule balise dans le (souvent un doublon thème + extension SEO).' => 'Keep a single <title> tag in the <head> (often a duplicate from the theme + an SEO plugin).',
        'Une seule balise' => 'A single <title> tag',
        'Supprimez les doublons de (thème et extension SEO qui en génèrent chacun une).' => 'Remove duplicate <meta name="description"> tags (the theme and an SEO plugin each generating one).',
        'Ajoutez (et une version 48×48 px minimum, exigée par Google).' => 'Add <link rel="icon" href="/favicon.svg"> (plus a version of at least 48×48 px, required by Google).',
        'Pas de : le navigateur passe en mode de compatibilité (quirks)' => 'No <!DOCTYPE html>: the browser switches to compatibility (quirks) mode',
        'Ajoutez tout en haut du document.' => 'Add <!DOCTYPE html> at the very top of the document.',
        'Ajoutez en premier dans le .' => 'Add <meta charset="utf-8"> as the first element in the <head>.',
        'Supprimez : elle n\'apporte rien.' => 'Remove <meta name="keywords">: it adds nothing.',
        'Ajoutez à chaque URL : Google explore plus vite les pages modifiées.' => 'Add <lastmod> to each URL: Google crawls updated pages faster.',
        'Redirection par : mal comprise par Google, pénalisante en accessibilité' => 'Redirect via <meta http-equiv="refresh">: poorly understood by Google and bad for accessibility',
        'Convertissez les images en WebP ou AVIF (avec pour les anciens navigateurs).' => 'Convert images to WebP or AVIF (with <picture> for older browsers).',
        'Ajoutez pour ces domaines.' => 'Add <link rel="preconnect" href="https://domain" crossorigin> for these domains.',
        'Ajoutez (1200×630 px).' => 'Add <meta property="og:image" content="https://…/share.jpg"> (1200×630 px).',
        'Ajoutez .' => 'Add <meta name="twitter:card" content="summary_large_image">.',
        'Associez chaque champ à un ou un aria-label (le placeholder ne suffit pas).' => 'Associate each field with a <label for> or an aria-label (a placeholder is not enough).',
        'Ajoutez (180×180 px).' => 'Add <link rel="apple-touch-icon" href="/apple-touch-icon.png"> (180×180 px).',
        'Ajoutez la balise viewport dans le , sans désactiver le zoom.' => 'Add the viewport tag in the <head>, without disabling zoom.',
        'Ajoutez un bloc JSON-LD dans le , format recommandé par Google, puis validez-le avec le test des résultats enrichis.' => 'Add a JSON-LD block in the <head>, Google\'s recommended format, then validate it with the Rich Results Test.',
        'L\'attribut lang sur indique la langue du contenu aux moteurs et aux synthèses vocales.' => 'The lang attribute on <html> tells search engines and text-to-speech tools the language of the content.',
        'Balise absente' => 'Missing <title> tag',
        'Attribut lang absent sur' => 'Missing lang attribute on <html>',
        'Attribut lang absent sur .' => 'Missing lang attribute on <html>.',
        'Adresse déclarée (PostalAddress ou balise ).' => 'Address declared (PostalAddress or <address> tag).',
        'Les fichiers lus ne contiennent aucune entrée .' => 'The files read contain no <url> entries.',
    ],

    'patterns' => [
        // Stripped-tag variants (see above).
        '{n} balises : Google n\'en retient qu\'une, au hasard' => '{n} <title> tags: Google keeps only one, at random',
        '{n} balises — envisagez un regroupement' => '{n} <script> tags — consider bundling them',
        '{n} paragraphe(s) de 40 à 150 mots, la taille d\'une réponse citable. Le texte hors balises (div, span) n\'est pas compté : un balisage en vrais paragraphes aide aussi à le découper.' => '{n} <p> paragraph(s) of 40 to 150 words, the size of a quotable answer. Text outside <p> tags (div, span) is not counted: marking it up as real paragraphs also helps split it.',
        '{n} paragraphe(s) de 40 à 150 mots, la taille d\'une réponse citable.' => '{n} <p> paragraph(s) of 40 to 150 words, the size of a quotable answer.',

        // "3,2 s" (French decimal comma) → "3.2 s"; the comma variant must come first.
        'Visiteurs réels : {i},{d} s' => 'Real visitors: {i}.{d} s',
        'Visiteurs réels : {s} s' => 'Real visitors: {s} s',
        'Test Google : {i},{d} s' => 'Google test: {i}.{d} s',
        'Test Google : {s} s' => 'Google test: {s} s',
        'Google mesure l\'arrivée du contenu principal en {i},{d} s {where} : c\'est rapide.' => 'Google measures the main content loading in {i}.{d} s {where}: that\'s fast.',
        'Google mesure l\'arrivée du contenu principal en {s} s {where} : c\'est rapide.' => 'Google measures the main content loading in {s} s {where}: that\'s fast.',
        'Google mesure l\'arrivée du contenu principal en {i},{d} s {where} (objectif : 2,5 s). Les pages lentes perdent des clients.' => 'Google measures the main content loading in {i}.{d} s {where} (target: 2.5 s). Slow pages lose customers.',
        'Google mesure l\'arrivée du contenu principal en {s} s {where} (objectif : 2,5 s). Les pages lentes perdent des clients.' => 'Google measures the main content loading in {s} s {where} (target: 2.5 s). Slow pages lose customers.',
    ],
];
