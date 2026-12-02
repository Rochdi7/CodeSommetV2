<?php

return [
    'title' => 'Convertir WebP en JPG ou PNG (et inversement) | CodeSommet',
    'meta_description' => 'Convertisseur WebP gratuit : WebP en JPG, WebP en PNG, PNG ou JPG en WebP. Conversion par lot dans votre navigateur, sans inscription ni envoi.',
    'meta_keywords' => 'convertir webp en jpg,webp en jpg,webp en png,png en webp,jpg en webp,convertisseur webp,convertir image webp',
    'og_title' => 'Convertisseur WebP - WebP en JPG ou PNG, PNG en WebP',
    'og_description' => 'Convertissez vos images WebP en JPG ou PNG, ou vos JPG et PNG en WebP, par lot et sans les envoyer sur un serveur.',
    'twitter_description' => 'WebP en JPG ou PNG, PNG et JPG en WebP : conversion par lot, gratuite et locale.',

    'breadcrumb' => 'Convertisseur WebP',
    'h1' => 'Convertisseur WebP : WebP en JPG ou PNG, JPG en WebP',
    'intro' => 'Une image WebP qui ne s\'ouvre pas dans votre logiciel ? Convertissez-la en JPG ou PNG. Un site trop lent ? Passez vos JPG et PNG en WebP. Jusqu\'à 50 images à la fois, sans quitter votre navigateur.',
    'usage' => 'images converties',

    'label_files' => 'Images (WebP, JPG, PNG, GIF, BMP ou AVIF)',
    'label_format' => 'Convertir en',
    'fmt_jpg' => 'JPG (compatible partout)',
    'fmt_png' => 'PNG (sans perte, transparence)',
    'fmt_webp' => 'WebP (plus léger pour le web)',
    'label_quality' => 'Qualité JPG / WebP',
    'q_75' => '75 % (plus léger)',
    'q_85' => '85 % (équilibré)',
    'q_92' => '92 % (haute qualité)',
    'q_100' => '100 % (maximum)',
    'label_bg' => 'Fond des zones transparentes (JPG)',
    'btn_submit' => 'Convertir les images',

    'how' => [
        'Sélectionnez une ou plusieurs images : WebP, JPG, PNG, GIF, BMP ou AVIF.',
        'Choisissez le format de sortie : JPG ou PNG pour ouvrir un WebP partout, WebP pour alléger les images d\'un site.',
        'Téléchargez chaque image convertie. La conversion se fait dans votre navigateur : vos fichiers ne sont jamais envoyés.',
    ],
    'faq_intro' => 'Passer d\'un format d\'image à l\'autre sans perdre en qualité',
    'faq' => [
        ['q' => 'Comment convertir une image WebP en JPG ?', 'a' => 'Sélectionnez votre fichier WebP, laissez « JPG » comme format de sortie et cliquez sur « Convertir les images ». Le JPG est prêt à télécharger en quelques secondes, avec le même nom de fichier.'],
        ['q' => 'Faut-il choisir JPG ou PNG pour convertir un WebP ?', 'a' => 'Choisissez JPG pour une photo : le fichier reste léger et s\'ouvre partout. Choisissez PNG pour un logo, une capture d\'écran ou une image avec transparence : la conversion est sans perte et conserve le fond transparent.'],
        ['q' => 'Pourquoi convertir mes images JPG ou PNG en WebP ?', 'a' => 'À qualité visuelle égale, un WebP pèse généralement 25 à 35 % de moins qu\'un JPG, et bien moins qu\'un PNG. Des images plus légères accélèrent le chargement des pages, améliorent les Core Web Vitals et aident votre référencement.'],
        ['q' => 'Mes images sont-elles envoyées sur un serveur ?', 'a' => 'Non. La conversion utilise le moteur de votre navigateur : les images ne quittent jamais votre appareil et ne sont pas enregistrées. Les métadonnées EXIF, dont la localisation GPS, ne sont pas recopiées dans le fichier converti.'],
        ['q' => 'Que deviennent les zones transparentes en JPG ?', 'a' => 'Le JPG ne gère pas la transparence : les zones transparentes sont remplies avec la couleur de fond choisie (blanc par défaut). Pour garder la transparence, convertissez en PNG ou en WebP.'],
        ['q' => 'La conversion en WebP fonctionne-t-elle sur tous les navigateurs ?', 'a' => 'Chrome, Edge, Firefox et Opera savent produire du WebP. Safari sait lire le WebP mais pas toujours en créer : si un message l\'indique, utilisez un autre navigateur pour cette conversion. La conversion vers JPG et PNG fonctionne partout.'],
    ],
    'related' => [
        ['slug' => 'image-compressor', 'title' => 'Compresseur d\'Images', 'desc' => 'Réduisez le poids de vos images sans perte visible'],
        ['slug' => 'svg-to-png', 'title' => 'Convertir SVG en PNG', 'desc' => 'Transformez un SVG en PNG haute résolution'],
        ['slug' => 'image-compression-analyzer', 'title' => 'Analyseur de Compression d\'Images', 'desc' => 'Repérez les images trop lourdes d\'une page'],
    ],
    'cta' => [
        'title' => 'Un Site Ralenti par ses Images ?',
        'text' => 'Nous optimisons vos images, votre code et votre hébergement pour un site rapide et bien noté par Google',
    ],
    'card_title' => 'Convertisseur WebP',
    'card_desc' => 'WebP en JPG ou PNG, JPG et PNG en WebP : conversion par lot, sans envoi de fichier',

    'x_picked_none' => 'Aucun fichier sélectionné. Les images restent sur votre appareil.',
    'x_stat_count' => 'Images converties',
    'x_stat_before' => 'Poids d\'origine',
    'x_stat_after' => 'Poids converti',
    'x_stat_diff' => 'Différence',
    'x_table_title' => 'Images converties',
    'x_table_note' => 'Les métadonnées EXIF (dont la localisation GPS) ne sont pas recopiées dans les fichiers convertis.',
];
