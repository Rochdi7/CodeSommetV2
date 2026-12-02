<?php

return [
    'title' => 'Encodeur Décodeur URL en Ligne Gratuit | CodeSommet',
    'meta_description' => 'Encodez ou décodez une URL en ligne : accents, espaces et caractères spéciaux en %XX (url encode / url decode), paramètres décomposés. Gratuit et local.',
    'meta_keywords' => 'url encode,url decode,encoder url,décoder url,encodage url,urlencode,encodage pourcent,caractères spéciaux url',
    'og_title' => 'Encodeur Décodeur URL - URL Encode et URL Decode en Ligne',
    'og_description' => 'Encodez les accents, espaces et caractères spéciaux d\'une URL, ou décodez une URL illisible et lisez ses paramètres.',
    'twitter_description' => 'URL encode et URL decode en ligne, avec décomposition des paramètres.',

    'breadcrumb' => 'Encodeur Décodeur URL',
    'h1' => 'Encodeur Décodeur URL en Ligne (URL Encode / Decode)',
    'intro' => 'Une URL pleine de %C3%A9 et de %20 à relire, ou un paramètre avec des accents et des espaces à intégrer dans un lien ? Encodez ou décodez en un clic et lisez chaque paramètre de l\'URL en clair.',
    'usage' => 'URL encodées ou décodées',

    'label_input' => 'Texte ou URL',
    'label_mode' => 'Opération',
    'mode_component' => 'Encoder un paramètre (encodeURIComponent)',
    'mode_full' => 'Encoder une URL complète (encodeURI)',
    'mode_decode' => 'Décoder (URL decode)',
    'btn_swap' => 'Réutiliser le résultat',
    'opt_lines' => 'Traiter chaque ligne séparément',
    'opt_plus' => 'Espaces en « + » (formulaires HTML)',
    'btn_submit' => 'Encoder / décoder',

    'how' => [
        'Collez le texte à encoder ou l\'URL à décoder.',
        'Choisissez l\'opération : encoder une valeur de paramètre, encoder une URL complète ou décoder.',
        'Copiez le résultat. Si c\'est une URL, ses paramètres s\'affichent décodés dans un tableau.',
    ],
    'faq_intro' => 'Comprendre l\'encodage des URL',
    'faq' => [
        ['q' => 'Qu\'est-ce que l\'encodage d\'URL ?', 'a' => 'Une URL ne peut contenir qu\'un jeu limité de caractères. Les autres (accents, espaces, &, ?, #…) sont remplacés par un « % » suivi de leur code hexadécimal en UTF-8 : l\'espace devient %20 et « é » devient %C3%A9. On parle aussi d\'encodage pourcent.'],
        ['q' => 'Quelle différence entre encoder un paramètre et une URL complète ?', 'a' => 'Encoder un paramètre (encodeURIComponent) transforme aussi les caractères qui structurent l\'URL, comme / ? & = : c\'est ce qu\'il faut pour une valeur placée après « = ». Encoder une URL complète (encodeURI) les conserve pour que l\'adresse reste fonctionnelle.'],
        ['q' => 'Pourquoi les espaces deviennent-ils parfois « + » ?', 'a' => 'Les formulaires HTML envoyés en GET encodent l\'espace en « + » plutôt qu\'en %20. Cochez l\'option « Espaces en + » pour reproduire ce format, ou pour décoder correctement une URL issue d\'un formulaire.'],
        ['q' => 'Comment décoder une URL illisible ?', 'a' => 'Collez l\'URL, choisissez « Décoder » et lancez l\'outil : les séquences %XX redeviennent des caractères lisibles et chaque paramètre (utm_source, q, etc.) est affiché en clair dans un tableau.'],
        ['q' => 'Faut-il des accents dans les URL de mon site ?', 'a' => 'Mieux vaut l\'éviter. Une URL avec accents fonctionne, mais elle s\'affiche encodée lorsqu\'on la copie et peut être mal recopiée. Pour le SEO, préférez des slugs en minuscules, sans accents, avec des tirets.'],
        ['q' => 'Mes données sont-elles envoyées sur un serveur ?', 'a' => 'Non. L\'encodage et le décodage se font dans votre navigateur : vos URL, qui peuvent contenir des jetons ou des données personnelles, ne quittent pas votre ordinateur.'],
    ],
    'related' => [
        ['slug' => 'base64-encoder', 'title' => 'Encodeur Décodeur Base64', 'desc' => 'Encodez et décodez du texte en Base64'],
        ['slug' => 'url-slug-generator', 'title' => 'Générateur de Slug URL', 'desc' => 'Des URL courtes, sans accents ni espaces'],
        ['slug' => 'utm-builder', 'title' => 'Générateur d\'URL UTM', 'desc' => 'Créez des liens de campagne traçables'],
    ],
    'cta' => [
        'title' => 'Des URL à Restructurer sur Votre Site ?',
        'text' => 'Nous concevons des architectures d\'URL claires, avec redirections propres et sans perte de référencement',
    ],
    'card_title' => 'Encodeur Décodeur URL',
    'card_desc' => 'URL encode et URL decode : accents et caractères spéciaux en %XX, paramètres lisibles',

    'x_output' => 'Résultat',
];
