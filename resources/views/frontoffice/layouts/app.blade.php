<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr" data-cs-path="{{ \App\Support\Localizer::currentInternalPath() }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    @php
        // Canonique par défaut : construite sur APP_URL pour rester stable
        // quel que soit l'hôte/schéma de la requête (www, http, proxy…).
        // Version FR (racine, slugs français) / EN (/en, slugs anglais) : voir
        // config/localization.php. Accueil sans « / » final, comme auparavant.
        $seoCanonical = rtrim(\App\Support\Localizer::canonical(), '/') ?: rtrim(config('app.url'), '/');
        $seoLocale = app()->getLocale();
        $seoAlternates = \App\Support\Localizer::alternates();
        // Version traduite non indexée (config localization.noindex_translations).
        $seoRobotsDefault = \App\Support\Localizer::isNoindexTranslation(\App\Support\Localizer::currentInternalPath())
            ? 'noindex, follow' : 'index, follow';
        $seoRobots = trim($__env->yieldContent('robots', $seoRobotsDefault));
    @endphp

    {{-- SEO par page --}}
    <title>@yield('title', __('layout.default_title'))</title>
    <meta name="description" content="@yield('meta_description', __('layout.default_description'))" />
    <meta name="author" content="CodeSommet" />
    <meta name="keywords" content="@yield('meta_keywords', __('layout.default_keywords'))" />
    <meta name="robots" content="{{ $seoRobots }}" />
    {{-- googlebot ne doit jamais contredire un noindex de la page. --}}
    <meta name="googlebot" content="{{ str_contains($seoRobots, 'noindex') ? $seoRobots : 'index, follow, max-video-preview:-1, max-image-preview:large, max-snippet:-1' }}" />
    @include('frontoffice.partials.tracking-head')

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', __('layout.default_title'))" />
    <meta property="og:description" content="@yield('og_description', __('layout.default_og_description'))" />
    <meta property="og:url" content="@yield('og_url', $seoCanonical)" />
    <meta property="og:site_name" content="CodeSommet" />
    <meta property="og:locale" content="@yield('og_locale', config("localization.locales.{$seoLocale}.og", 'fr_FR'))" />
    @foreach ($seoAlternates as $seoAltLocale => $seoAltUrl)
        @if ($seoAltLocale !== $seoLocale)
            <meta property="og:locale:alternate" content="{{ config("localization.locales.{$seoAltLocale}.og") }}" />
        @endif
    @endforeach
    <meta property="og:image" content="@yield('og_image', asset('heros/saas-hero.webp'))" />
    <meta property="og:image:width" content="@yield('og_image_width', '1536')" />
    <meta property="og:image:height" content="@yield('og_image_height', '1024')" />
    <meta property="og:image:alt" content="@yield('og_image_alt', __('layout.default_og_image_alt'))" />
    <meta property="og:type" content="@yield('og_type', 'website')" />

    {{-- Carte Twitter --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@@code_sommet" />
    <meta name="twitter:creator" content="@@code_sommet" />
    {{-- twitter:title : à défaut d'une valeur dédiée, reprend og:title de la page (sinon le titre générique). --}}
    <meta name="twitter:title" content="{!! trim($__env->yieldContent('twitter_title')) !== '' ? $__env->yieldContent('twitter_title') : $__env->yieldContent('og_title', __('layout.default_title')) !!}" />
    <meta name="twitter:description" content="@yield('twitter_description', __('layout.default_description'))" />
    <meta name="twitter:image" content="@yield('twitter_image', asset('heros/saas-hero.webp'))" />

    {{-- Canonical --}}
    <link rel="canonical" href="@yield('canonical', $seoCanonical)" />

    {{-- Versions linguistiques (hreflang réciproques ; x-default = FR, langue par défaut).
         Pages FR uniquement (blog) ou noindex : aucune alternative déclarée. --}}
    @if (count($seoAlternates) > 1 && ! str_contains($seoRobots, 'noindex'))
        @foreach ($seoAlternates as $seoAltLocale => $seoAltUrl)
            <link rel="alternate" hreflang="{{ config("localization.locales.{$seoAltLocale}.hreflang") }}" href="{{ $seoAltUrl }}" />
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ $seoAlternates[config('localization.default')] }}" />
    @endif

    {{-- Traductions des scripts : csT('texte FR') renvoie le texte de la langue
         courante (dictionnaires js/i18n/*.js chargés en EN uniquement ; en FR
         csT est l'identité, rien ne change). Défini avant tout script. --}}
    <script>window.CS_LOCALE='{{ $seoLocale }}';window.CS_I18N=window.CS_I18N||{};window.csT=function(s,v){var r=(window.CS_I18N&&Object.prototype.hasOwnProperty.call(window.CS_I18N,s))?window.CS_I18N[s]:s;if(v){for(var k in v){if(Object.prototype.hasOwnProperty.call(v,k)){r=String(r).split('{'+k+'}').join(v[k]);}}}return r;};</script>
    @if ($seoLocale === 'en')
        @if (is_file(public_path('js/i18n/en-core.js')))<script src="{{ asset_v('js/i18n/en-core.js') }}" defer></script>@endif
        @if (request()->is('tools') || request()->is('tools/*'))
            @foreach (['en-tools-a', 'en-tools-b'] as $seoI18n)
                @if (is_file(public_path("js/i18n/{$seoI18n}.js")))<script src="{{ asset_v("js/i18n/{$seoI18n}.js") }}" defer></script>@endif
            @endforeach
        @endif
    @endif

    {{-- Favicons --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon/favicon.ico') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" href="{{ asset('favicon/apple-touch-icon.png') }}" sizes="180x180" />
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}" />

    {{-- Polices critiques au-dessus de la ligne de flottaison (H1 = Phudu, corps/CTA = Inter).
         Préchargées pour supprimer la fenêtre de swap (CLS) et accélérer le LCP texte. --}}
    <link rel="preload" href="{{ asset('fonts/phudu-latin.woff2') }}" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="{{ asset('fonts/inter-latin.woff2') }}" as="font" type="font/woff2" crossorigin />

    {{-- Feuilles de style. Accueil : CSS critique inliné (règles au-dessus de la
         ligne de flottaison, extraites par scripts/extract-critical-css.cjs — à
         régénérer via `npm run critical` après toute modif CSS), feuilles complètes
         chargées hors chemin critique ; la cascade finale reste identique. --}}
    @if (request()->routeIs('home') && is_file(public_path('css/critical-home.min.css')))
        <style>{!! file_get_contents(public_path('css/critical-home.min.css')) !!}</style>
        <link rel="stylesheet" href="{{ asset_v('css/main.css') }}" media="print" onload="this.media='all'" />
        <link rel="stylesheet" href="{{ asset_v('css/components.min.css') }}" media="print" onload="this.media='all'" />
        <noscript>
            <link rel="stylesheet" href="{{ asset_v('css/main.css') }}" />
            <link rel="stylesheet" href="{{ asset_v('css/components.min.css') }}" />
        </noscript>
    @else
        <link rel="stylesheet" href="{{ asset_v('css/main.css') }}" />
        <link rel="stylesheet" href="{{ asset_v('css/components.min.css') }}" />
    @endif

    {{-- Tableau de bord des résultats d'analyse. Chargé uniquement sur /tools :
         inutile ailleurs. Feuille dédiée plutôt qu'utilitaires Tailwind, car le
         balisage des résultats est produit par JavaScript à l'exécution et
         échappe donc au purge — les classes dynamiques (bg-emerald-50,
         ring-amber-200…) étaient absentes du CSS compilé. --}}
    @if (request()->is('tools') || request()->is('tools/*') || request()->is('*/tools/*'))
        <link rel="stylesheet" href="{{ asset_v('css/tool-results.min.css') }}" />
        <script src="{{ asset_v('js/tools/report-capture.js') }}" defer></script>
    @endif

    {{-- Toastr (notifications) : hors chemin critique — aucune notification ne se
         déclenche avant interaction. Motif print→all avec repli noscript.
         Auto-hébergé (toastr 2.1.4 épinglé) : plus de dépendance à cdnjs, donc
         plus de violation CSP script-src/style-src ni d'entrée dans le panneau
         Chrome DevTools > Issues. --}}
    <link rel="stylesheet" href="{{ asset_v('vendor/toastr/toastr-2.1.4.min.css') }}"
        media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="{{ asset_v('css/toastr-theme.css') }}" media="print" onload="this.media='all'" />
    <noscript>
        <link rel="stylesheet" href="{{ asset_v('vendor/toastr/toastr-2.1.4.min.css') }}" />
        <link rel="stylesheet" href="{{ asset_v('css/toastr-theme.css') }}" />
    </noscript>

    {{-- Données structurées par page --}}
    @yield('structured_data')

    {{-- Éléments supplémentaires du head par page (CSS additionnel, préchargements, etc.) --}}
    @stack('head')

    {{-- Données structurées globales + par type de page (Organization, WebSite, BreadcrumbList, Service, WebApplication) --}}
    @include('frontoffice.partials.structured-data')

    {{-- Sans JavaScript, le script de fin de <body> ne retire jamais le preloader :
         on le masque d'office pour ne jamais bloquer l'accès au contenu. --}}
    <noscript><style>#preloader{display:none}</style></noscript>
</head>

<body class="antialiased">

    {{-- Preloader --}}
    <div id="preloader" aria-hidden="true">
        <div class="preloader-inner">
            <img src="{{ asset('logo.svg') }}" alt="CodeSommet" class="preloader-logo" width="160" height="40" />
            <div class="preloader-spinner">
                <div class="preloader-bar"></div>
            </div>
        </div>
    </div>

    {{-- En-tête desktop --}}
    @include('frontoffice.partials.header')

    {{-- En-tête mobile --}}
    @include('frontoffice.partials.header-mobile')

    {{-- Contenu principal --}}
    <main>
        @yield('content')
    </main>

    {{-- Pied de page --}}
    @include('frontoffice.partials.footer')

    {{-- Fenêtre de réservation Cal.com --}}
    @include('frontoffice.partials.cal-modal')

    {{-- Boutons flottants (WhatsApp + retour en haut) --}}
    @include('frontoffice.partials.floating-actions')

    {{-- Pop-up d'offre : -30% sur le premier projet --}}
    @include('frontoffice.partials.promo-popup')

    {{-- Toastr (notifications) — defer préserve l'ordre jQuery → toastr → init
         et libère le parseur (les notifications ne partent qu'après interaction).
         jQuery 3.7.1 et toastr 2.1.4 sont auto-hébergés (public/vendor/) et
         épinglés en version — plus de dépendance à cdnjs.cloudflare.com. --}}
    <script src="{{ asset_v('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
    <script src="{{ asset_v('vendor/toastr/toastr-2.1.4.min.js') }}" defer></script>
    <script src="{{ asset_v('js/toastr-init.js') }}" defer></script>

    {{-- Dissuasion d'inspection du code source : clic droit, raccourcis
         DevTools / view-source, sélection, copie et glisser-déposer.
         Chargé sans defer pour être actif dès le parsing, avant toute
         interaction possible. Dissuasion seulement — voir l'en-tête du
         fichier : aucun secret ne doit vivre côté client. --}}
    <script src="{{ asset_v('js/devtools-deterrent.min.js') }}"></script>

    {{-- JS principal --}}
    <script src="{{ asset_v('js/app.min.js') }}" defer></script>
    <script src="{{ asset_v('js/rails.js') }}" defer></script>
    <script src="{{ asset_v('js/custom-select.min.js') }}" defer></script>

    {{-- Analytics interne (pages vues, clics sur chaque bouton, formulaires,
         scroll, temps de lecture → /api/track → admin « Trafic & leads »).
         Indépendant de Google Analytics. --}}
    <script src="{{ asset_v('js/analytics.min.js') }}" defer></script>

    {{-- Preloader dismiss — dès DOMContentLoaded : le CSS critique étant inliné,
         la page est entièrement stylée au premier rendu, l'overlay n'a plus de
         raison d'attendre window.load (le délai de rendu LCP mesurait ~2,45 s,
         soit exactement l'ancien plafond). load + 2,5 s restent en filets. --}}
    <script>
        (function() {
            var done = false;

            function dismiss() {
                if (done) return;
                done = true;
                var p = document.getElementById('preloader');
                if (p) {
                    p.classList.add('loaded');
                    setTimeout(function() {
                        p.remove();
                    }, 600);
                }
            }
            // Ce script inline en fin de <body> s'exécute dès que le HTML est
            // parsé — AVANT le téléchargement des scripts defer (contrairement
            // à DOMContentLoaded, qui les attend : ~1,5 s de délai LCP en 4G
            // lente). Deux rAF = première opportunité de peinture, page déjà
            // entièrement stylée par le CSS critique inliné.
            requestAnimationFrame(function() {
                requestAnimationFrame(dismiss);
            });
            document.addEventListener('DOMContentLoaded', dismiss);
            window.addEventListener('load', dismiss);
            setTimeout(dismiss, 2500);
        })();
    </script>

    {{-- Google Analytics 4, Tag Manager, Meta Pixel, Clarity — IDs et activation
         gérés depuis l'admin « Intégrations & tags » (chargement différé, voir le partial). --}}
    @include('frontoffice.partials.tracking-tags')

    {{-- Intégration Cal.com --}}
    @stack('scripts')

</body>

</html>
