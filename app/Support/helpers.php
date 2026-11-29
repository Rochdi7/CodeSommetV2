<?php

if (! function_exists('asset_v')) {
    /**
     * asset() with a content-version query string (?v=<filemtime>) so static
     * CSS/JS can be served with "Cache-Control: immutable" (see public/.htaccess):
     * editing the file changes the URL and busts every cache instantly.
     */
    function asset_v(string $path): string
    {
        // foo.js / foo.css → foo.min.js / foo.min.css when that build exists and
        // is not older than the source (npm run minify, scripts/minify-assets.cjs).
        // A stale .min is ignored, so the readable source is served instead.
        if (preg_match('/^(.+)(?<!\.min)\.(js|css)$/', $path, $m)) {
            $src = public_path($path);
            $min = public_path($m[1].'.min.'.$m[2]);
            if (is_file($min) && is_file($src) && filemtime($min) >= filemtime($src)) {
                $path = $m[1].'.min.'.$m[2];
            }
        }

        $full = public_path($path);
        $version = is_file($full) ? filemtime($full) : null;

        return asset($path).($version ? '?v='.$version : '');
    }
}

if (! function_exists('lurl')) {
    /**
     * URL publique localisée d'un chemin interne : lurl('/about') → /a-propos (FR)
     * ou /en/about (EN). Ancres et query conservées (lurl('/#faq') → /en#faq).
     * Les chemins qui ne sont pas des pages publiques sont rendus tels quels.
     */
    function lurl(string $path, ?string $locale = null): string
    {
        return \App\Support\Localizer::localizeUrl($path, $locale);
    }
}

if (! function_exists('localize_links')) {
    /**
     * Réécrit les liens internes d'un fragment HTML (contenu de blog stocké en
     * base avec les anciens chemins /services/…, /tools/…) vers les URL
     * publiques de la langue courante — évite une redirection 301 par lien.
     *
     * Les balises portant hreflang= (sélecteur de langue, <link rel="alternate">)
     * visent volontairement l'AUTRE langue : elles ne sont jamais réécrites
     * (sinon /contact ou / — même chemin en FR et en EN — basculeraient en /en).
     */
    function localize_links(?string $html, ?string $locale = null): string
    {
        $rewriteHref = function ($m) use ($locale) {
            $url = $m[2];
            if (preg_match('#^https?://#i', $url)) {
                $rel = preg_replace('#^https?://(?:www\.)?codesommet\.com#i', '', $url) ?: '/';
                $loc = \App\Support\Localizer::localizeUrl($rel, $locale);

                return 'href='.$m[1].($loc === $rel ? $url : rtrim(config('app.url'), '/').$loc).$m[1];
            }

            return 'href='.$m[1].\App\Support\Localizer::localizeUrl($url, $locale).$m[1];
        };

        return (string) preg_replace_callback(
            '/<(?:a|link|area)\b[^>]*>/i',
            function ($tag) use ($rewriteHref) {
                // hreflang et canonique sont déjà calculés par Localizer : les
                // « relocaliser » cassait la canonique FR des articles /en/blog/*
                // (seulement sur le domaine de prod, le motif ne visant que codesommet.com).
                if (stripos($tag[0], 'hreflang=') !== false || preg_match('/\brel=(["\'])canonical\1/i', $tag[0])) {
                    return $tag[0];
                }

                return preg_replace_callback(
                    '/\bhref=(["\'])((?:https?:\/\/(?:www\.)?codesommet\.com)?\/(?!\/)[^"\']*)\1/i',
                    $rewriteHref,
                    $tag[0]
                );
            },
            (string) $html
        );
    }
}
