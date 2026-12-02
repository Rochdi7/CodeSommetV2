<?php

return [
    'title' => 'Comparer Deux Textes en Ligne Gratuit | CodeSommet',
    'meta_description' => 'Comparez deux textes et voyez les différences surlignées ligne par ligne ou mot à mot : ajouts, suppressions, taux de similarité. Gratuit, 100 % local.',
    'meta_keywords' => 'comparer deux textes,comparateur de texte,comparer texte en ligne,différence entre deux textes,diff texte,comparer deux documents',
    'og_title' => 'Comparer Deux Textes en Ligne - Différences Surlignées',
    'og_description' => 'Collez deux versions d\'un texte et repérez instantanément chaque ajout, suppression ou modification, ligne par ligne ou mot à mot.',
    'twitter_description' => 'Comparez deux textes et voyez chaque différence surlignée, directement dans votre navigateur.',

    'breadcrumb' => 'Comparer Deux Textes',
    'h1' => 'Comparer Deux Textes en Ligne',
    'intro' => 'Collez la version d\'origine et la version modifiée : le comparateur surligne en rouge ce qui a été supprimé et en vert ce qui a été ajouté, ligne par ligne ou mot à mot, avec un taux de similarité.',
    'usage' => 'textes comparés',

    'label_left' => 'Texte d\'origine',
    'label_right' => 'Texte modifié',
    'ph_left' => 'Collez ici la première version…',
    'ph_right' => 'Collez ici la seconde version…',
    'label_mode' => 'Niveau de comparaison',
    'mode_line' => 'Ligne par ligne (code, listes, contrats)',
    'mode_word' => 'Mot à mot (articles, paragraphes)',
    'btn_swap' => 'Inverser les deux textes',
    'opt_case' => 'Ignorer majuscules et minuscules',
    'opt_space' => 'Ignorer les espaces en trop',
    'btn_submit' => 'Comparer les textes',

    'how' => [
        'Collez la version d\'origine à gauche et la version modifiée à droite.',
        'Choisissez la comparaison ligne par ligne (code, listes) ou mot à mot (rédaction), et ignorez si besoin la casse ou les espaces.',
        'Lisez les différences surlignées, puis copiez le résultat ou exportez-le en CSV. Les textes ne quittent jamais votre navigateur.',
    ],
    'faq_intro' => 'Trouver rapidement ce qui a changé entre deux versions',
    'faq' => [
        ['q' => 'Comment comparer deux textes en ligne ?', 'a' => 'Collez le premier texte dans le champ « Texte d\'origine », le second dans « Texte modifié », puis cliquez sur « Comparer les textes ». Les suppressions apparaissent en rouge, les ajouts en vert et les parties identiques restent sans couleur.'],
        ['q' => 'Quelle différence entre la comparaison ligne par ligne et mot à mot ?', 'a' => 'Ligne par ligne convient au code, aux listes et aux fichiers de configuration : chaque ligne est comparée entière, puis les mots modifiés sont surlignés à l\'intérieur. Mot à mot convient aux articles et paragraphes, où une phrase reformulée ne doit pas marquer tout le paragraphe comme changé.'],
        ['q' => 'Mes textes sont-ils envoyés sur un serveur ?', 'a' => 'Non. La comparaison s\'exécute entièrement dans votre navigateur : aucun texte n\'est transmis ni enregistré. Vous pouvez comparer des contrats, du code ou des contenus confidentiels en toute sécurité.'],
        ['q' => 'Comment est calculé le taux de similarité ?', 'a' => 'C\'est la part des lignes (ou des mots) identiques dans les deux textes : deux fois le nombre d\'éléments communs divisé par le total des deux versions. 100 % signifie que les textes sont identiques avec les options choisies.'],
        ['q' => 'Peut-on comparer deux documents Word ou PDF ?', 'a' => 'Oui, en copiant leur texte dans les deux champs. La mise en forme (gras, couleurs, images) n\'est pas comparée, seulement le contenu textuel, ce qui suffit pour repérer une clause modifiée ou un paragraphe ajouté.'],
        ['q' => 'Cet outil détecte-t-il le contenu dupliqué en SEO ?', 'a' => 'Il compare deux textes que vous fournissez. Pour vérifier si deux pages web se ressemblent trop, utilisez notre vérificateur de contenu dupliqué, qui récupère et compare directement les pages à partir de leurs URL.'],
    ],
    'related' => [
        ['slug' => 'duplicate-content-checker', 'title' => 'Vérificateur de Contenu Dupliqué', 'desc' => 'Comparez deux pages web à partir de leurs URL'],
        ['slug' => 'word-counter', 'title' => 'Compteur de Mots et de Caractères', 'desc' => 'Mots, caractères et temps de lecture d\'un texte'],
        ['slug' => 'text-editor', 'title' => 'Éditeur de Texte en Ligne', 'desc' => 'Triez, dédoublonnez et nettoyez des lignes de texte'],
    ],
    'cta' => [
        'title' => 'Des Contenus à Réviser sur Tout le Site ?',
        'text' => 'Nous auditons et réécrivons vos pages pour qu\'elles soient uniques, claires et bien référencées',
    ],
    'card_title' => 'Comparer Deux Textes',
    'card_desc' => 'Repérez chaque ajout et suppression entre deux versions, ligne par ligne ou mot à mot',

    'x_stat_added' => 'Ajouts',
    'x_stat_removed' => 'Suppressions',
    'x_stat_same' => 'Identiques',
    'x_stat_similarity' => 'Similarité',
    'x_diff_title' => 'Différences',
    'x_diff_legend' => 'En rouge : supprimé du texte d\'origine. En vert : ajouté dans le texte modifié. Numéros : ligne dans chaque version.',
];
