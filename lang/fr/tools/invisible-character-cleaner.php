<?php

return [
    'title' => 'Nettoyeur de Caractère Invisible Gratuit | CodeSommet',
    'meta_description' => 'Détectez et supprimez les caractères invisibles d\'un texte : largeur nulle, marques de direction, espaces insécables. Rapport détaillé, 100 % local.',
    'meta_keywords' => 'caractères invisibles,zero width space,espace insécable,nettoyer texte,caractères cachés,u+200b,texte copié coller',
    'og_title' => 'Nettoyeur de Caractère Invisible Gratuit | CodeSommet',
    'og_description' => 'Trouvez et supprimez les caractères invisibles qui perturbent vos titres, balises et contenus copiés-collés.',
    'twitter_description' => 'Détectez et supprimez les caractères invisibles d\'un texte, dans votre navigateur.',

    'breadcrumb' => 'Caractères Invisibles',
    'h1' => 'Nettoyeur de Caractères Invisibles Gratuit',
    'intro' => 'Un texte copié depuis un traitement de texte, une messagerie ou un outil en ligne peut contenir des caractères invisibles qui cassent les recherches, les balises title ou la mise en page. Repérez-les et nettoyez-les.',
    'usage' => 'textes nettoyés',

    'label_input' => 'Texte à vérifier',
    'opt_spaces' => 'Remplacer les espaces spéciaux (insécables, fines…) par des espaces normaux',
    'opt_collapse' => 'Réduire les espaces multiples',
    'opt_quotes' => 'Redresser les guillemets et apostrophes typographiques',
    'opt_ellipsis' => 'Remplacer « … » par « ... »',
    'btn_submit' => 'Analyser et nettoyer',

    'how' => [
        'Collez votre texte : titres, méta descriptions, articles, listes.',
        'Choisissez les normalisations facultatives (espaces, guillemets, points de suspension).',
        'Consultez le rapport par type de caractère, puis copiez le texte nettoyé.',
    ],
    'faq_intro' => 'Comprendre les caractères invisibles',
    'faq' => [
        ['q' => 'Quels caractères sont toujours supprimés ?', 'a' => 'Les espaces de largeur nulle (U+200B à U+200D, U+2060, U+FEFF), les marques et contrôles de direction (U+200E, U+200F, U+202A à U+202E, U+2066 à U+2069), le trait d\'union conditionnel (U+00AD) et les caractères de balise Unicode (U+E0000 à U+E007F). Ils ne s\'affichent pas mais modifient le texte.'],
        ['q' => 'Pourquoi c\'est un problème pour le SEO ?', 'a' => 'Un caractère invisible dans une balise title, une URL ou un mot-clé crée une chaîne différente de celle attendue : recherches internes qui échouent, doublons apparents, affichage inattendu dans les résultats.'],
        ['q' => 'Les emojis sont-ils conservés ?', 'a' => 'Oui. Le joint de largeur nulle (U+200D) qui compose certains emojis est conservé lorsqu\'il se trouve entre deux emojis, et les sélecteurs de variante ne sont pas touchés.'],
        ['q' => 'Cet outil rend-il un texte « indétectable » ?', 'a' => 'Non. Il nettoie des caractères techniques ; il ne modifie ni le style ni le vocabulaire d\'un texte et ne prétend pas masquer son origine.'],
        ['q' => 'Qu\'est-ce qu\'un caractère invisible ?', 'a' => 'Un caractère invisible est un caractère Unicode qui n\'affiche rien à l\'écran mais reste présent dans le texte : espace de largeur nulle, marque de direction, espace insécable ou trait d\'union conditionnel. Ils arrivent souvent par copier-coller depuis un traitement de texte, un PDF, un site web ou un outil de rédaction, et peuvent casser une recherche, une URL ou une balise sans que vous le voyiez. Cet outil les repère, les liste et les supprime.'],
    ],
    'related' => [
        ['slug' => 'word-counter', 'title' => 'Compteur de Mots', 'desc' => 'Mots, caractères et temps de lecture'],
        ['slug' => 'text-editor', 'title' => 'Éditeur de Texte Ligne par Ligne', 'desc' => 'Dédoublonnez, triez et filtrez vos listes'],
        ['slug' => 'serp-snippet-preview', 'title' => 'Aperçu SERP', 'desc' => 'Prévisualisez titre et description dans Google'],
    ],
    'cta' => [
        'title' => 'Des Contenus à Fiabiliser à Grande Échelle ?',
        'text' => 'Nous mettons en place des chaînes de publication propres, du rédactionnel jusqu\'aux balises SEO',
    ],
    'card_title' => 'Nettoyeur de Caractères Invisibles',
    'card_desc' => 'Repérez et supprimez espaces de largeur nulle, contrôles de direction et espaces insécables',
    'x_0_caractere' => '0 caractère',
    'x_collez_titre_meta_description_ou' => 'Collez un titre, une méta description ou un article…',
    'x_normalisations_facultatives' => 'Normalisations facultatives',
    'x_caracteres_invisibles' => 'Caractères invisibles',
    'x_espaces_speciaux' => 'Espaces spéciaux',
    'x_autres_normalisations' => 'Autres normalisations',
    'x_longueur_finale' => 'Longueur finale',
    'x_texte_origine_caracteres_surlignes' => 'Texte d\'origine (caractères surlignés)',
    'x_texte_nettoye' => 'Texte nettoyé',
    'x_caracteres_trouves' => 'Caractères trouvés',
];
