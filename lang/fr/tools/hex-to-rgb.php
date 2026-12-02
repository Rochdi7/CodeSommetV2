<?php

return [
    'title' => 'Convertisseur HEX en RGB - Code Couleur | CodeSommet',
    'meta_description' => 'Convertissez un code couleur HEX en RGB et inversement, avec HSL, CMJN et contraste WCAG. Plusieurs couleurs à la fois, sélecteur intégré. Gratuit.',
    'meta_keywords' => 'hex en rgb,convertisseur hex rgb,rgb en hex,code couleur hex,code couleur rgb,convertir couleur,hex to rgb,hsl,cmjn',
    'og_title' => 'Convertisseur HEX en RGB - HSL, CMJN et Contraste',
    'og_description' => 'Un code couleur HEX en RGB, RGB en HEX, avec HSL, CMJN et le contraste WCAG du texte blanc et noir.',
    'twitter_description' => 'HEX en RGB, RGB en HEX, HSL et CMJN en un clic.',

    'breadcrumb' => 'HEX en RGB',
    'h1' => 'Convertisseur HEX en RGB (et RGB en HEX)',
    'intro' => 'Collez un ou plusieurs codes couleur, en HEX, RGB ou HSL : obtenez toutes les notations utiles pour le CSS et l\'impression, plus le contraste du texte blanc et noir sur cette couleur.',
    'usage' => 'couleurs converties',

    'label_input' => 'Codes couleur (un par ligne)',
    'label_picker' => 'Ajouter avec le sélecteur',
    'x_formats' => 'Formats acceptés : #RGB, #RRGGBB, #RRGGBBAA, rgb(), rgba(), hsl(), hsla() ou « 255, 128, 0 ».',
    'btn_submit' => 'Convertir les couleurs',

    'how' => [
        'Collez vos codes couleur, un par ligne, ou choisissez une couleur avec le sélecteur.',
        'Cliquez sur « Convertir les couleurs » : chaque couleur est traduite en HEX, RGB, HSL et CMJN.',
        'Vérifiez le contraste WCAG du texte blanc et noir sur chaque couleur, puis copiez ou exportez le tableau.',
    ],
    'faq_intro' => 'Passer d\'une notation de couleur à l\'autre',
    'faq' => [
        ['q' => 'Comment convertir un code HEX en RGB ?', 'a' => 'Un code HEX comme #00AEEF regroupe trois paires hexadécimales : 00 pour le rouge, AE pour le vert, EF pour le bleu. Converties en décimal, elles donnent rgb(0, 174, 239). Collez le code dans l\'outil pour obtenir la conversion instantanément.'],
        ['q' => 'Comment convertir RGB en HEX ?', 'a' => 'Chaque valeur de 0 à 255 est écrite sur deux chiffres hexadécimaux : rgb(255, 128, 0) devient #FF8000. Collez simplement rgb(255, 128, 0) ou « 255, 128, 0 » dans le champ.'],
        ['q' => 'À quoi sert le code HEX à 8 caractères ?', 'a' => 'Les deux derniers caractères indiquent l\'opacité : #FF000080 est un rouge à 50 % d\'opacité, l\'équivalent de rgba(255, 0, 0, 0.5). Les navigateurs modernes le comprennent tous.'],
        ['q' => 'Quand utiliser HSL plutôt que RGB ?', 'a' => 'HSL (teinte, saturation, luminosité) est plus intuitif pour créer des variantes : on garde la teinte et on change la luminosité pour obtenir une version plus claire ou plus foncée d\'une couleur de marque.'],
        ['q' => 'Le CMJN affiché suffit-il pour l\'impression ?', 'a' => 'C\'est une conversion mathématique indicative. Pour une impression fidèle, demandez à votre imprimeur le profil colorimétrique à utiliser : les valeurs CMJN réelles dépendent du papier et de la presse.'],
        ['q' => 'Que signifient les badges AA et AAA ?', 'a' => 'Ce sont les niveaux de contraste des règles d\'accessibilité WCAG. Un ratio d\'au moins 4,5:1 (AA) est requis pour un texte normal, 3:1 pour un grand texte, et 7:1 pour le niveau AAA. L\'outil indique si un texte blanc ou noir reste lisible sur la couleur.'],
    ],
    'related' => [
        ['slug' => 'color-palette-generator', 'title' => 'Générateur de Palette de Couleurs', 'desc' => 'Extrayez la palette d\'une image en codes HEX'],
        ['slug' => 'svg-to-png', 'title' => 'Convertir SVG en PNG', 'desc' => 'Exportez vos logos SVG en PNG haute résolution'],
        ['slug' => 'css-minifier', 'title' => 'Minificateur CSS', 'desc' => 'Allégez vos feuilles de style'],
    ],
    'cta' => [
        'title' => 'Une Charte Graphique à Appliquer sur Votre Site ?',
        'text' => 'Nous concevons des sites fidèles à votre identité visuelle, accessibles et rapides',
    ],
    'card_title' => 'Convertisseur HEX en RGB',
    'card_desc' => 'Codes couleur HEX, RGB, HSL et CMJN, avec le contraste WCAG du texte',

    'x_table_title' => 'Couleurs converties',
    'x_table_note' => 'Contraste : ratio WCAG d\'un texte blanc puis d\'un texte noir posé sur la couleur (AA ≥ 4,5, AAA ≥ 7).',
];
