<?php

return [
    'title' => 'Convertir SVG en PNG Gratuit, Haute Résolution | CodeSommet',
    'meta_description' => 'Convertissez un SVG en PNG haute résolution (×2, ×4, ×8 ou largeur au pixel près), fond transparent conservé. Aussi en JPG ou WebP. Gratuit, 100 % local.',
    'meta_keywords' => 'svg en png,convertir svg en png,svg to png,convertisseur svg,svg en jpg,exporter svg en png,svg png haute résolution',
    'og_title' => 'Convertir SVG en PNG - Haute Résolution, Fond Transparent',
    'og_description' => 'Transformez vos fichiers ou votre code SVG en PNG net à la taille voulue, avec fond transparent, sans envoyer vos fichiers.',
    'twitter_description' => 'SVG en PNG haute résolution, fond transparent conservé, directement dans votre navigateur.',

    'breadcrumb' => 'SVG en PNG',
    'h1' => 'Convertir SVG en PNG en Haute Résolution',
    'intro' => 'Un logo ou une icône au format SVG à intégrer dans un document, un réseau social ou un logiciel qui ne lit pas le SVG ? Convertissez-le en PNG net, à la taille exacte souhaitée, avec son fond transparent.',
    'usage' => 'SVG convertis',

    'label_files' => 'Fichiers SVG',
    'label_code' => 'Ou collez le code SVG',
    'label_scale' => 'Agrandissement',
    'scale_1' => '×1 (taille d\'origine)',
    'scale_2' => '×2 (écrans Retina)',
    'scale_4' => '×4 (impression)',
    'scale_8' => '×8 (très grande taille)',
    'label_width' => 'Ou largeur exacte (px)',
    'ph_width' => 'ex. 1200',
    'label_format' => 'Format de sortie',
    'opt_transparent' => 'Garder le fond transparent (PNG, WebP)',
    'label_bg' => 'Couleur de fond',
    'btn_submit' => 'Convertir en PNG',

    'how' => [
        'Choisissez un ou plusieurs fichiers SVG, ou collez directement le code SVG.',
        'Réglez la taille : un agrandissement (×2 pour les écrans Retina, ×4 pour l\'impression) ou une largeur exacte en pixels.',
        'Téléchargez le PNG. Le rendu se fait dans votre navigateur : vos fichiers ne sont jamais envoyés.',
    ],
    'faq_intro' => 'Passer du vectoriel à une image PNG nette',
    'faq' => [
        ['q' => 'Comment convertir un SVG en PNG ?', 'a' => 'Choisissez votre fichier SVG (ou collez son code), sélectionnez la taille voulue puis cliquez sur « Convertir en PNG ». L\'aperçu s\'affiche et le PNG est prêt à télécharger.'],
        ['q' => 'Le PNG sera-t-il flou ?', 'a' => 'Non : le SVG est vectoriel, il est redessiné à la taille demandée avant l\'export. Choisissez ×2 ou ×4, ou une largeur précise, pour obtenir un PNG parfaitement net même en grand format.'],
        ['q' => 'Le fond transparent est-il conservé ?', 'a' => 'Oui, en PNG et en WebP tant que l\'option « Garder le fond transparent » est cochée. Décochez-la pour ajouter une couleur de fond. Le JPG ne gère pas la transparence : le fond est alors toujours rempli.'],
        ['q' => 'Pourquoi mon SVG s\'affiche-t-il mal ou sans texte ?', 'a' => 'Un SVG qui charge des polices web, des images ou des feuilles de style externes ne peut pas les embarquer lors de la conversion. Vectorisez le texte (convertir en tracés) ou intégrez les images en base64 dans le SVG avant de le convertir.'],
        ['q' => 'Quelle taille maximale puis-je exporter ?', 'a' => 'Jusqu\'à 8 192 pixels de côté. Au-delà, l\'image est automatiquement réduite à cette limite en gardant ses proportions.'],
        ['q' => 'Faut-il utiliser SVG ou PNG sur un site web ?', 'a' => 'Pour les logos et icônes, gardez le SVG sur votre site : il est léger et net sur tous les écrans. Le PNG reste utile là où le SVG n\'est pas accepté : réseaux sociaux, e-mails, documents bureautiques ou favicons anciens.'],
    ],
    'related' => [
        ['slug' => 'webp-converter', 'title' => 'Convertisseur WebP', 'desc' => 'WebP en JPG ou PNG, et JPG ou PNG en WebP'],
        ['slug' => 'image-compressor', 'title' => 'Compresseur d\'Images', 'desc' => 'Réduisez le poids de vos PNG et JPG'],
        ['slug' => 'hex-to-rgb', 'title' => 'Convertisseur HEX en RGB', 'desc' => 'Convertissez les codes couleur de vos visuels'],
    ],
    'cta' => [
        'title' => 'Une Identité Visuelle à Mettre en Ligne ?',
        'text' => 'Nous intégrons vos logos et visuels dans un site rapide, net sur tous les écrans et bien référencé',
    ],
    'card_title' => 'Convertir SVG en PNG',
    'card_desc' => 'Transformez un SVG en PNG haute résolution, fond transparent conservé',

    'x_table_title' => 'Fichiers convertis',
    'x_table_note' => 'Les polices, images et styles externes au SVG ne sont pas chargés : vectorisez le texte avant la conversion.',
];
