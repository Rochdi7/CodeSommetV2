<?php

/*
|--------------------------------------------------------------------------
| Pages publiques statiques (whitelists)
|--------------------------------------------------------------------------
| Source unique de vérité pour les slugs des pages services et villes.
| Utilisée par routes/web.php (validation) et par le sitemap dynamique.
| Ajouter une page = créer la vue Blade + ajouter le slug ici.
*/

return [

    // Landing pages EN sans version française, publiées (indexables, dans le sitemap).
    'en_only_services' => [
        'custom-software-development',
        'website-redesign-services',
    ],

    // Landing pages EN en attente d'informations du propriétaire (périmètre réel).
    // Servies seulement si EN_DRAFT_PAGES=true, en noindex et hors sitemap.
    'en_draft_enabled' => (bool) env('EN_DRAFT_PAGES', false),
    'en_draft_services' => [
        'website-maintenance-services',
    ],

    'services' => [
        'ecommerce-website-development',
        'saas-platform-development',
        'fintech-platform-development',
        'fintech-website-development',
        'healthcare-website-development',
        'education-website-development',
        'edtech-platform-development',
        'elearning-platform-development',
        'online-course-platform-development',
        'university-website-development',
        'language-school-website-development',
        'study-abroad-website-development',
        'immigration-consultancy-website-development',
        'real-estate-website-development',
        'telemedicine-platform-development',
        'telemedicine-website-development',
        'seo-maroc',
    ],

    // NOTE : « doha » et « kuwait-city » ont été retirés — aucune vue n'existe
    // pour ces villes, la route renvoyait systématiquement un 404.
    'cities' => [
        'worldwide',
        'casablanca', 'marrakech', 'rabat', 'tangier', 'agadir',
        'dubai', 'abudhabi', 'riyadh',
        'london', 'amsterdam', 'berlin', 'paris', 'copenhagen',
        'dublin', 'brussels', 'zurich', 'stockholm',
        'madrid', 'barcelona', 'lisbon', 'rome', 'milan',
        'new-york', 'san-francisco', 'los-angeles', 'austin',
        'seattle', 'boston', 'chicago', 'denver', 'toronto', 'vancouver',
        'tunis', 'cairo', 'lagos',
    ],

    // Études de cas noindexées (exclues du sitemap et du schéma par page).
    // Le contenu de mon-asso, morocco-quest et glamworlds a été corrigé pour
    // décrire les projets réels : le noindex temporaire a donc été levé.
    'noindexed_case_studies' => [],

    'legal' => [
        'privacy-policy',
        'terms-of-service',
        'refund-policy',
        'cookie-policy',
        'acceptable-use',
    ],

];
