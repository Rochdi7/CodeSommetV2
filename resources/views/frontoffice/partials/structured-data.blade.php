{{--
    Données structurées globales + par type de page.
    Construites en tableaux PHP puis sérialisées en JSON-LD (jamais de JSON
    concaténé à la main). JSON_HEX_TAG empêche toute rupture de balise <script>.
--}}
@php
    $sdSiteUrl = rtrim(config('app.url'), '/');
    $sdOrgId = $sdSiteUrl.'/#organization';
    $sdPageUrl = $seoCanonical ?? \App\Support\Localizer::canonical();
    // URL absolue publique (langue courante) d'un chemin interne.
    $sdUrl = fn (string $internal): string => $sdSiteUrl.(($p = \App\Support\Localizer::localizePath($internal)) === '/' ? '/' : $p);
    $sdLang = config('localization.locales.'.app()->getLocale().'.schema', 'fr');
    $sdHomeUrl = $sdUrl('/');

    $sdSchemas = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $sdOrgId,
            'name' => 'CodeSommet',
            'alternateName' => 'Code Sommet',
            'url' => $sdSiteUrl,
            'logo' => asset('logo.svg'),
            'description' => __('layout.org_description'),
            'foundingDate' => '2018',
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'MA'],
            'areaServed' => 'Worldwide',
            'knowsAbout' => explode('|', __('sd.knows_about')),
            'sameAs' => [
                'https://www.linkedin.com/in/codesommet',
                'https://www.instagram.com/code_sommet/',
                'https://www.facebook.com/codesommetagency',
                'https://www.youtube.com/@codesommet',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'telephone' => '+212632582096',
                'email' => 'codesommet@gmail.com',
                'availableLanguage' => ['English', 'French', 'Arabic'],
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $sdSiteUrl.'/#website',
            'url' => $sdSiteUrl,
            'name' => 'CodeSommet',
            'inLanguage' => config('localization.default', 'fr'), // langue principale du site (entité unique, même @id partout)
            'publisher' => ['@id' => $sdOrgId],
        ],
    ];

    // Titre court d'une page à partir de son titre SEO (« Nom - Sous-titre | Marque » → « Nom »).
    $sdShortTitle = function (?string $full, string $fallbackSlug): string {
        if (! $full || str_contains($full, '.title')) {
            return \Illuminate\Support\Str::headline($fallbackSlug);
        }
        $t = trim(\Illuminate\Support\Str::before($full, '|'));
        $t = trim(\Illuminate\Support\Str::before($t, ' - ')) ?: $t;
        if (app()->getLocale() === 'en') {
            // Titres EN historiques : « Nom – Sous-titre » ou « Nom: Sous-titre ».
            $t = trim(\Illuminate\Support\Str::before($t, ' – ')) ?: $t;
            $t = trim(\Illuminate\Support\Str::before($t, ': ')) ?: $t;
        }
        return $t !== '' ? $t : \Illuminate\Support\Str::headline($fallbackSlug);
    };

    // Article pour les pages de contenu éditorial (guides d'outils, pages légales).
    $sdArticle = function (string $title, string $description) use ($__env, $sdOrgId, $sdPageUrl, $sdSiteUrl, $sdLang): array {
        $sdImage = trim($__env->yieldContent('og_image')) ?: asset('heros/saas-hero.webp');
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => trim(\Illuminate\Support\Str::before($title, '|')),
            'description' => $description,
            'url' => $sdPageUrl,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $sdPageUrl],
            'image' => $sdImage,
            'inLanguage' => $sdLang,
            // Nom + URL en ligne (comme les articles de blog) : un @id seul est
            // signalé « author.name manquant » par certains validateurs.
            'author' => ['@type' => 'Organization', '@id' => $sdOrgId, 'name' => 'CodeSommet', 'url' => $sdSiteUrl],
            'publisher' => ['@type' => 'Organization', '@id' => $sdOrgId, 'name' => 'CodeSommet',
                'logo' => ['@type' => 'ImageObject', 'url' => asset('logo.svg')]],
            'isPartOf' => ['@id' => $sdSiteUrl.'/#website'],
        ];
    };

    $sdRoute = request()->route();
    $sdRouteName = $sdRoute?->getName();
    $sdCrumbs = null;

    if ($sdRouteName === 'service' && ($sdSlug = $sdRoute->parameter('slug'))) {
        $sdLeaf = $sdShortTitle(__("services/{$sdSlug}-agency.title"), $sdSlug);
        $sdCrumbs = [[__('sd.home'), $sdHomeUrl], [__('sd.industries'), $sdUrl('/industries')], [$sdLeaf, $sdPageUrl]];
        $sdSchemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $sdLeaf,
            'serviceType' => $sdLeaf,
            'description' => __("services/{$sdSlug}-agency.meta_description"),
            'provider' => ['@id' => $sdOrgId],
            'areaServed' => 'Worldwide',
            'url' => $sdPageUrl,
        ];
    } elseif ($sdRouteName === 'tool' && ($sdSlug = $sdRoute->parameter('slug'))) {
        $sdLeaf = $sdShortTitle(__("tools/{$sdSlug}.title"), $sdSlug);
        $sdCrumbs = [[__('sd.home'), $sdHomeUrl], [__('sd.tools'), $sdUrl('/tools')], [$sdLeaf, $sdPageUrl]];
        $sdSchemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => $sdLeaf,
            'url' => $sdPageUrl,
            'description' => __("tools/{$sdSlug}.meta_description"),
            // Catégorie selon la nature réelle de l'outil (SEO / marketing par défaut).
            'applicationCategory' => match (true) {
                in_array($sdSlug, ['base64-encoder', 'json-formatter', 'css-minifier', 'html-minifier', 'html-to-text',
                    'url-slug-generator', 'robots-txt-generator', 'xml-sitemap-generator', 'meta-refresh-generator',
                    'hreflang-generator', 'schema-generator', 'faq-schema-generator', 'local-business-schema',
                    'chatbot-script-generator', 'url-encoder', 'timestamp-converter'], true) => 'DeveloperApplication',
                in_array($sdSlug, ['color-palette-generator', 'og-preview-generator', 'hex-to-rgb', 'svg-to-png'], true) => 'DesignApplication',
                in_array($sdSlug, ['word-counter', 'text-case-converter', 'lorem-ipsum-generator', 'qr-code-generator',
                    'text-compare', 'webp-converter', 'image-compressor'], true) => 'UtilitiesApplication',
                $sdSlug === 'ssl-certificate-checker' => 'SecurityApplication',
                default => 'BusinessApplication',
            },
            'operatingSystem' => 'Web',
            'isAccessibleForFree' => true,
            // Outils réellement gratuits : offre à 0. Aucune note / avis n'est ajouté.
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            'provider' => ['@id' => $sdOrgId],
            'inLanguage' => $sdLang,
        ];
        // La page outil porte aussi un guide (mode d'emploi, FAQ) : Article décrivant ce contenu.
        $sdSchemas[] = $sdArticle(__("tools/{$sdSlug}.title"), __("tools/{$sdSlug}.meta_description"));
    } elseif (in_array($sdRouteName, ['privacy-policy', 'terms-of-service', 'refund-policy', 'cookie-policy', 'acceptable-use'], true)) {
        $sdSchemas[] = $sdArticle(__("legal/{$sdRouteName}.title"), __("legal/{$sdRouteName}.meta_description"));
    } elseif ($sdRouteName === 'location' && ($sdCity = $sdRoute->parameter('city'))) {
        $sdLeaf = $sdShortTitle(__("locations/web-development-company-{$sdCity}.title"), $sdCity);
        $sdCrumbs = [[__('sd.home'), $sdHomeUrl], [__('sd.locations'), $sdUrl('/locations')], [$sdLeaf, $sdPageUrl]];
    } elseif ($sdRouteName === 'case-study' && ($sdSlug = $sdRoute->parameter('slug'))
        && ! in_array($sdSlug, config('pages.noindexed_case_studies', []), true)) {
        $sdLeaf = $sdShortTitle(__("our-work/{$sdSlug}.title"), $sdSlug);
        $sdCrumbs = [[__('sd.home'), $sdHomeUrl], [__('sd.our_work'), $sdUrl('/our-work')], [$sdLeaf, $sdPageUrl]];
        // Le site / SaaS livré au client, conçu et développé par CodeSommet.
        // CreativeWork et non Product : Google exige offers, review ou
        // aggregateRating pour un Product (rich results « invalide » sinon),
        // et nous n'inventons ni prix ni avis.
        $sdCaseImage = [
            'akoubri' => 'mockups/akoubri-top.webp',
            'authentic-morocco-adventures' => 'mockups/authentic-morocco-adventures-top.webp',
            'dental-pro' => 'mockups/dental-pro-top.webp',
            'glamworlds' => 'mockups/glamworlds-top.webp',
            'gls-sprachenzentrum' => 'mockups/gls-top.webp',
            'morocco-quest' => 'mockups/morocco-quest-top.webp',
            'mednoukhal' => 'mockups/mednoukhal-top.webp',
            'koora-daily' => 'videos/thumbs/koora-daily-football-scores-showcase.jpg',
            'ausbildungo' => 'videos/thumbs/ausbildungo-apprenticeship-guide-showcase.jpg',
            'mon-asso' => 'images/partners/monasso-hd.webp',
        ][$sdSlug] ?? null;
        $sdCaseTitle = trim(\Illuminate\Support\Str::before(__("our-work/{$sdSlug}.title"), '|'));
        $sdSchemas[] = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $sdLeaf,
            'description' => __("our-work/{$sdSlug}.meta_description"),
            'url' => $sdPageUrl,
            'genre' => str_contains($sdCaseTitle, ' - ') ? trim(\Illuminate\Support\Str::after($sdCaseTitle, ' - ')) : null,
            'image' => $sdCaseImage ? asset($sdCaseImage) : null,
            'inLanguage' => $sdLang,
            'creator' => ['@id' => $sdOrgId],
            'publisher' => ['@id' => $sdOrgId],
        ]);
    } elseif ($sdRouteName === 'case-study.video' && isset($video, $videoSlug)) {
        // Watch page : seule page du site qui déclare la vidéo (VideoObject).
        $sdCaseLeaf = $sdShortTitle(__("our-work/{$videoSlug}.title"), $videoSlug);
        $sdCrumbs = [
            [__('sd.home'), $sdHomeUrl],
            [__('sd.our_work'), $sdUrl('/our-work')],
            [$sdCaseLeaf, $sdUrl('/our-work/'.$videoSlug)],
            [__('videos.breadcrumb'), $sdPageUrl],
        ];
        $sdSchemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            '@id' => $sdPageUrl.'#video',
            'name' => __("videos.{$videoSlug}.name"),
            'description' => __("videos.{$videoSlug}.description"),
            'thumbnailUrl' => [asset($video['thumbnail'])],
            'uploadDate' => $video['upload_date'],
            'duration' => $video['duration'],
            'contentUrl' => asset($video['file']),
            'encodingFormat' => 'video/mp4',
            'width' => $video['width'],
            'height' => $video['height'],
            'inLanguage' => $sdLang,
            'isFamilyFriendly' => true,
            'url' => $sdPageUrl,
            'mainEntityOfPage' => $sdPageUrl,
            'publisher' => ['@id' => $sdOrgId],
            'creator' => ['@id' => $sdOrgId],
            'about' => ['@type' => 'CreativeWork', 'name' => $sdCaseLeaf, 'url' => $sdUrl('/our-work/'.$videoSlug)],
        ];
    } elseif ($sdRouteName === 'blog.show' && isset($post)) {
        $sdCrumbs = [[__('sd.home'), $sdHomeUrl], ['Blog', $sdUrl('/blog')], [$post->title, $sdPageUrl]];
    }

    if ($sdRouteName === 'home') {
        $sdSchemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => rtrim($sdHomeUrl, '/').'/#webpage',
            'url' => $sdHomeUrl,
            'name' => __('home.title'),
            'description' => __('home.meta_description'),
            'isPartOf' => ['@id' => $sdSiteUrl.'/#website'],
            'about' => ['@id' => $sdOrgId],
            'inLanguage' => $sdLang,
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => asset('heros/saas-hero.webp')],
        ];
    }

    // FAQPage : questions/réponses issues des mêmes clés de traduction que le bloc FAQ visible
    // (faq_q1..N / faq_a1..N), afin que le schéma reflète exactement le texte affiché.
    $sdFaqNs = match ($sdRouteName) {
        'service' => isset($sdSlug) ? "services/{$sdSlug}-agency" : null,
        'location' => isset($sdCity) ? "locations/web-development-company-{$sdCity}" : null,
        // Pages outils dont la FAQ visible lit faq_q1..N (website-analyzer, crawl-visualizer).
        'tool' => isset($sdSlug) ? "tools/{$sdSlug}" : null,
        // Accueil : home-faq.blade.php affiche home.faq_q1..N.
        'home' => 'home',
        default => null,
    };
    if ($sdFaqNs) {
        $sdFaqItems = [];
        for ($sdI = 1; $sdI <= 50; $sdI++) {
            $sdQKey = "{$sdFaqNs}.faq_q{$sdI}";
            $sdAKey = "{$sdFaqNs}.faq_a{$sdI}";
            if (! \Illuminate\Support\Facades\Lang::has($sdQKey) || ! \Illuminate\Support\Facades\Lang::has($sdAKey)) {
                break;
            }
            $sdQ = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(__($sdQKey)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            $sdA = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(__($sdAKey)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($sdQ === '' || $sdA === '') {
                break;
            }
            $sdFaqItems[] = [
                '@type' => 'Question',
                'name' => $sdQ,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $sdA],
            ];
        }
        // Outils v2 : la FAQ visible lit le tableau `faq` ([q, a]) du fichier de langue.
        if ($sdFaqItems === [] && $sdRouteName === 'tool' && is_array($sdFaqList = __("{$sdFaqNs}.faq"))) {
            foreach ($sdFaqList as $sdItem) {
                $sdQ = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) ($sdItem['q'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                $sdA = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) ($sdItem['a'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if ($sdQ !== '' && $sdA !== '') {
                    $sdFaqItems[] = ['@type' => 'Question', 'name' => $sdQ, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $sdA]];
                }
            }
        }
        if ($sdFaqItems !== []) {
            $sdSchemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $sdFaqItems,
            ];
        }
    }

    if ($sdCrumbs) {
        $sdSchemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($sdCrumbs)->map(fn ($c, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c[0],
                'item' => $c[1],
            ])->values()->all(),
        ];
    }
@endphp
@foreach ($sdSchemas as $sdSchema)
    <script type="application/ld+json">{!! json_encode($sdSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endforeach
