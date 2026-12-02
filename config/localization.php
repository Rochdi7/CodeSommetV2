<?php

/*
|--------------------------------------------------------------------------
| Localisation FR / EN — URL publiques
|--------------------------------------------------------------------------
| Le site a deux versions :
|   - FR (langue par défaut, marché Maroc) : à la racine, slugs français
|     optimisés pour les requêtes « agence web / création site web + ville ».
|   - EN : préfixe /en, slugs anglais (= chemins internes historiques).
|
| Les routes Laravel (routes/web.php) restent définies sur les chemins
| internes historiques (/about, /services/…, /tools/…). Le middleware
| LocalizeRequest traduit l'URL publique entrante vers le chemin interne, et
| le générateur d'URL (LocalizedUrlGenerator) fait l'inverse : route('about')
| donne /a-propos en FR et /en/about en EN. Les anciennes URL (chemins
| internes servis sans préfixe) redirigent en 301 vers le slug FR.
|
| Ajouter une page = ajouter son chemin interne => slug FR ci-dessous.
| Une page interne absente de ces tables garde le même chemin en FR
| (ex. /contact, /blog) et reste servie telle quelle.
*/

return [

    'default' => 'fr',

    'locales' => [
        'fr' => ['prefix' => '', 'name' => 'Français', 'hreflang' => 'fr', 'og' => 'fr_FR', 'schema' => 'fr'],
        'en' => ['prefix' => '/en', 'name' => 'English', 'hreflang' => 'en', 'og' => 'en_US', 'schema' => 'en'],
    ],

    // Chemins internes qui n'existent qu'en français (pas d'URL /en).
    'fr_only_prefixes' => ['/blog/preview'],

    // Articles de blog : l'URL /en existe (interface traduite, contenu géré dans
    // l'admin) mais il n'y a qu'un seul contenu par article. Pas de hreflang ni
    // d'entrée sitemap EN, et la canonique reste l'URL française (pas de doublon).
    'fr_content_prefixes' => ['/blog/'],

    // Pages dont la version traduite (/en) reste accessible aux visiteurs mais
    // n'est pas indexée : noindex, follow, hors sitemap et hors hreflang.
    // /blog : l'index EN liste des articles en français. À retirer de cette
    // liste dès que des articles anglais sont publiés.
    'noindex_translations' => ['/blog'],

    // Chemin interne => slug public FR. Les chemins absents restent identiques en FR.
    'fr_paths' => [
        '/about' => '/a-propos',
        '/get-quote' => '/devis-site-web',
        '/our-work' => '/realisations',
        '/industries' => '/secteurs',
        '/locations' => '/agence-web-maroc',
        '/tools' => '/outils',

        // Pages légales
        '/legal/privacy-policy' => '/legal/politique-de-confidentialite',
        '/legal/terms-of-service' => '/legal/conditions-generales-utilisation',
        '/legal/refund-policy' => '/legal/politique-de-remboursement',
        '/legal/cookie-policy' => '/legal/politique-de-cookies',
        '/legal/acceptable-use' => '/legal/politique-utilisation-acceptable',

        // Services (mot-clé principal FR de chaque page)
        '/services/ecommerce-website-development' => '/services/creation-site-ecommerce-maroc',
        '/services/saas-platform-development' => '/services/developpement-saas',
        '/services/fintech-platform-development' => '/services/developpement-fintech',
        '/services/fintech-website-development' => '/services/creation-site-web-fintech',
        '/services/healthcare-website-development' => '/services/agence-web-sante',
        '/services/education-website-development' => '/services/creation-site-internet-ecole',
        '/services/edtech-platform-development' => '/services/developpement-plateforme-edtech',
        '/services/elearning-platform-development' => '/services/plateforme-e-learning-sur-mesure',
        '/services/online-course-platform-development' => '/services/plateforme-formation-en-ligne',
        '/services/university-website-development' => '/services/creation-site-web-universite',
        '/services/language-school-website-development' => '/services/creation-site-web-ecole-de-langues',
        '/services/study-abroad-website-development' => '/services/creation-site-agence-etudes-etranger',
        '/services/immigration-consultancy-website-development' => '/services/creation-site-web-cabinet-immigration',
        '/services/real-estate-website-development' => '/services/creation-site-immobilier',
        '/services/telemedicine-platform-development' => '/services/logiciel-teleconsultation',
        '/services/telemedicine-website-development' => '/services/site-web-cabinet-medical',
        '/services/seo-maroc' => '/services/agence-seo-maroc',

        // Villes — Maroc (requêtes « agence web / création site web + ville »)
        '/web-development-company/worldwide' => '/agence-web-offshore-maroc',
        '/web-development-company/casablanca' => '/agence-web-casablanca',
        '/web-development-company/marrakech' => '/creation-site-web-marrakech',
        '/web-development-company/rabat' => '/agence-web-rabat',
        '/web-development-company/tangier' => '/creation-site-web-tanger',
        '/web-development-company/agadir' => '/agence-web-agadir',
        // Villes — international
        '/web-development-company/dubai' => '/developpement-web-dubai',
        '/web-development-company/abudhabi' => '/developpement-web-abu-dhabi',
        '/web-development-company/riyadh' => '/developpement-web-riyad',
        '/web-development-company/london' => '/developpement-web-londres',
        '/web-development-company/amsterdam' => '/developpement-web-amsterdam',
        '/web-development-company/berlin' => '/developpement-web-berlin',
        '/web-development-company/paris' => '/developpement-web-paris',
        '/web-development-company/copenhagen' => '/developpement-web-copenhague',
        '/web-development-company/dublin' => '/developpement-web-dublin',
        '/web-development-company/brussels' => '/creation-site-web-bruxelles',
        '/web-development-company/zurich' => '/developpement-web-zurich',
        '/web-development-company/stockholm' => '/developpement-web-stockholm',
        '/web-development-company/madrid' => '/developpement-web-madrid',
        '/web-development-company/barcelona' => '/developpement-web-barcelone',
        '/web-development-company/lisbon' => '/developpement-web-lisbonne',
        '/web-development-company/rome' => '/developpement-web-rome',
        '/web-development-company/milan' => '/developpement-web-milan',
        '/web-development-company/new-york' => '/developpement-web-new-york',
        '/web-development-company/san-francisco' => '/developpement-web-san-francisco',
        '/web-development-company/los-angeles' => '/developpement-web-los-angeles',
        '/web-development-company/austin' => '/developpement-web-austin',
        '/web-development-company/seattle' => '/developpement-web-seattle',
        '/web-development-company/boston' => '/developpement-web-boston',
        '/web-development-company/chicago' => '/developpement-web-chicago',
        '/web-development-company/denver' => '/developpement-web-denver',
        '/web-development-company/toronto' => '/developpement-web-toronto',
        '/web-development-company/vancouver' => '/developpement-web-vancouver',
        '/web-development-company/tunis' => '/developpement-web-tunis',
        '/web-development-company/cairo' => '/developpement-web-le-caire',
        '/web-development-company/lagos' => '/developpement-web-lagos',

        // Outils (/outils/…)
        '/tools/ai-crawler-access-checker' => '/outils/acces-robots-ia',
        '/tools/ai-readiness-checker' => '/outils/test-preparation-ia-geo',
        '/tools/base64-encoder' => '/outils/encodeur-decodeur-base64',
        '/tools/blog-title-generator' => '/outils/generateur-titres-blog',
        '/tools/bot-viewer' => '/outils/page-vue-par-googlebot',
        '/tools/broken-link-checker' => '/outils/verificateur-liens-brises',
        '/tools/canonical-checker' => '/outils/verificateur-balise-canonical',
        '/tools/chatbot-script-generator' => '/outils/generateur-script-chatbot',
        '/tools/color-palette-generator' => '/outils/generateur-palette-couleurs',
        '/tools/core-web-vitals-checker' => '/outils/test-core-web-vitals',
        '/tools/crawl-optimization-checker' => '/outils/optimisation-budget-crawl',
        '/tools/crawl-visualizer' => '/outils/visualiseur-crawl',
        '/tools/css-minifier' => '/outils/minificateur-css',
        '/tools/domain-authority-checker' => '/outils/score-fondations-seo',
        '/tools/domain-extractor' => '/outils/extracteur-domaines',
        '/tools/domain-health-checker' => '/outils/sante-domaine-dns-ssl',
        '/tools/duplicate-content-checker' => '/outils/verificateur-contenu-duplique',
        '/tools/eeat-signals-checker' => '/outils/verificateur-signaux-eeat',
        '/tools/expired-domain-checker' => '/outils/verificateur-domaines-expires',
        '/tools/faq-schema-generator' => '/outils/generateur-schema-faq',
        '/tools/heading-analyzer' => '/outils/analyseur-titres-h1-h6',
        '/tools/hreflang-generator' => '/outils/generateur-hreflang',
        '/tools/hex-to-rgb' => '/outils/convertisseur-hex-rgb',
        '/tools/html-minifier' => '/outils/minificateur-html',
        '/tools/html-to-text' => '/outils/convertisseur-html-texte',
        '/tools/image-alt-analyzer' => '/outils/analyseur-texte-alt',
        '/tools/image-compression-analyzer' => '/outils/analyseur-compression-images',
        '/tools/image-compressor' => '/outils/compresseur-images',
        '/tools/internal-link-analyzer' => '/outils/analyseur-liens-internes',
        '/tools/invisible-character-cleaner' => '/outils/nettoyeur-caracteres-invisibles',
        '/tools/json-formatter' => '/outils/formateur-json',
        '/tools/keyword-density-analyzer' => '/outils/densite-mots-cles',
        '/tools/keyword-modifier-generator' => '/outils/generateur-variantes-mots-cles',
        '/tools/landing-page-generator' => '/outils/generateur-landing-page',
        '/tools/llms-txt-generator' => '/outils/generateur-llms-txt',
        '/tools/local-business-schema' => '/outils/generateur-schema-localbusiness',
        '/tools/lorem-ipsum-generator' => '/outils/generateur-lorem-ipsum',
        '/tools/meta-extractor' => '/outils/extracteur-metadonnees',
        '/tools/meta-refresh-generator' => '/outils/generateur-meta-refresh',
        '/tools/meta-tag-generator' => '/outils/generateur-balises-meta',
        '/tools/mobile-friendly-test' => '/outils/test-compatibilite-mobile',
        '/tools/ngram-extractor' => '/outils/extracteur-ngrammes',
        '/tools/nofollow-link-checker' => '/outils/verificateur-liens-nofollow',
        '/tools/og-preview-generator' => '/outils/apercu-open-graph',
        '/tools/page-speed-analyzer' => '/outils/analyseur-vitesse-page',
        '/tools/qr-code-generator' => '/outils/generateur-qr-code',
        '/tools/readability-analyzer' => '/outils/analyseur-lisibilite',
        '/tools/redirect-checker' => '/outils/verificateur-redirections',
        '/tools/robots-txt-generator' => '/outils/generateur-robots-txt',
        '/tools/robots-txt-tester' => '/outils/testeur-robots-txt',
        '/tools/robots-validator' => '/outils/validateur-robots-txt',
        '/tools/schema-generator' => '/outils/generateur-schema-json-ld',
        '/tools/security-headers-checker' => '/outils/test-en-tetes-securite',
        '/tools/serp-snippet-preview' => '/outils/apercu-serp-google',
        '/tools/svg-to-png' => '/outils/convertir-svg-en-png',
        '/tools/sitemap-url-extractor' => '/outils/extracteur-url-sitemap',
        '/tools/sitemap-validator' => '/outils/validateur-sitemap-xml',
        '/tools/ssl-certificate-checker' => '/outils/verificateur-certificat-ssl',
        '/tools/structured-data-extractor' => '/outils/extracteur-donnees-structurees',
        '/tools/text-compare' => '/outils/comparer-deux-textes',
        '/tools/text-case-converter' => '/outils/convertisseur-majuscule-minuscule',
        '/tools/timestamp-converter' => '/outils/convertisseur-timestamp-unix',
        '/tools/text-editor' => '/outils/editeur-texte-ligne',
        '/tools/url-editor' => '/outils/editeur-url',
        '/tools/url-encoder' => '/outils/encodeur-decodeur-url',
        '/tools/url-slug-generator' => '/outils/generateur-slug-url',
        '/tools/utm-builder' => '/outils/generateur-url-utm',
        '/tools/webp-converter' => '/outils/convertisseur-webp',
        '/tools/website-analyzer' => '/outils/analyseur-site-web',
        '/tools/website-readiness-checker' => '/outils/verificateur-preparation-site',
        '/tools/word-counter' => '/outils/compteur-de-mots',
        '/tools/xml-sitemap-generator' => '/outils/generateur-sitemap-xml',
    ],

    // Préfixes traduits (études de cas : le slug = nom du projet, conservé).
    // Chemin interne => préfixe FR. S'applique à /our-work/{slug} et /our-work/{slug}/video.
    'fr_prefixes' => [
        '/our-work/' => '/realisations/',
    ],

];
