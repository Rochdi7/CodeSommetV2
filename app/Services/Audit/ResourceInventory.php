<?php

namespace App\Services\Audit;

use App\Services\HtmlDocument;
use DOMElement;

/**
 * Inventaire du balisage pour l'audit complet : ressources chargées
 * (scripts, feuilles de style, images, polices, iframes…), scripts et styles
 * inline, formulaires, accessibilité, doublons de balises.
 *
 * Ne fait aucune requête : tout est lu dans le DOM déjà parsé.
 */
final class ResourceInventory
{
    private const GENERIC_ANCHORS = [
        'cliquez ici', 'cliquer ici', 'ici', 'en savoir plus', 'lire la suite', 'plus', 'voir plus', 'suite',
        'click here', 'here', 'read more', 'learn more', 'more', 'this', 'link', 'lien', 'en savoir +',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function collect(HtmlDocument $dom, string $pageUrl): array
    {
        $base = '';
        foreach ($dom->query('//base[@href]') as $node) {
            $base = $node->getAttribute('href');
            break;
        }
        $pageSite = UrlResolver::site(UrlResolver::host($pageUrl));
        $resources = [];
        $seen = [];

        $push = function (string $raw, string $type, array $extra = []) use (&$resources, &$seen, $pageUrl, $base, $pageSite): void {
            $url = UrlResolver::resolve($raw, $pageUrl, $base);
            if ($url === null) {
                return;
            }
            $key = $type . '|' . $url;
            if (isset($seen[$key])) {
                return;
            }
            $seen[$key] = true;
            $host = UrlResolver::host($url);
            $resources[] = [
                'url' => $url,
                'type' => $type,
                'host' => $host,
                'firstParty' => UrlResolver::site($host) === $pageSite,
                'insecure' => str_starts_with(strtolower($url), 'http://'),
            ] + $extra;
        };

        // ── Scripts ──────────────────────────────────────────────────────
        $inlineScripts = 0;
        $inlineScriptBytes = 0;
        $inlineHashes = [];
        $inlineWithNonce = 0;
        $documentWrite = false;
        $unload = false;
        $syncXhr = false;
        foreach ($dom->query('//script') as $node) {
            $type = strtolower(trim($node->getAttribute('type')));
            if ($type !== '' && ! in_array($type, ['text/javascript', 'application/javascript', 'module', 'text/ecmascript'], true)) {
                continue; // JSON-LD, gabarits, données
            }
            $src = $node->getAttribute('src');
            if ($src !== '') {
                $inHead = self::inHead($node);
                $async = $node->hasAttribute('async');
                $defer = $node->hasAttribute('defer');
                $module = $type === 'module';
                $push($src, 'script', [
                    'inHead' => $inHead,
                    'async' => $async,
                    'defer' => $defer,
                    'module' => $module,
                    'nonce' => $node->hasAttribute('nonce'),
                    // Bloquant = script classique synchrone dans le <head>.
                    'blocking' => $inHead && ! $async && ! $defer && ! $module,
                ]);

                continue;
            }

            $code = $node->textContent;
            if (trim($code) === '') {
                continue;
            }
            $inlineScripts++;
            $inlineScriptBytes += strlen($code);
            if ($node->hasAttribute('nonce')) {
                $inlineWithNonce++;
            }
            if (count($inlineHashes) < 40) {
                $inlineHashes[] = ['sha256' => base64_encode(hash('sha256', $code, true)), 'nonce' => $node->hasAttribute('nonce')];
            }
            if (preg_match('/\bdocument\.write(ln)?\s*\(/', $code)) {
                $documentWrite = true;
            }
            if (preg_match('/addEventListener\s*\(\s*[\'"]unload[\'"]|\bonunload\s*=/', $code)) {
                $unload = true;
            }
            if (preg_match('/\.open\s*\(\s*[\'"][A-Z]+[\'"]\s*,[^,)]+,\s*false\s*\)/', $code)) {
                $syncXhr = true;
            }
        }

        // ── <link> : styles, préchargements, icônes ──────────────────────
        $preconnects = [];
        $favicon = false;
        $appleTouch = false;
        $manifest = false;
        $preloads = [];
        foreach ($dom->query('//link[@href]') as $node) {
            $rel = ' ' . strtolower(preg_replace('/\s+/', ' ', $node->getAttribute('rel'))) . ' ';
            $href = $node->getAttribute('href');
            $media = strtolower(trim($node->getAttribute('media')));

            if (str_contains($rel, ' stylesheet ')) {
                $inHead = self::inHead($node);
                $nonBlockingMedia = $media !== '' && $media !== 'all' && $media !== 'screen';
                $push($href, 'style', [
                    'inHead' => $inHead,
                    'media' => $media,
                    'blocking' => ! $nonBlockingMedia && ! str_contains($rel, ' alternate ') && ! $node->hasAttribute('disabled'),
                    'nonce' => $node->hasAttribute('nonce'),
                ]);
            }
            if (str_contains($rel, ' preload ') || str_contains($rel, ' modulepreload ')) {
                $as = strtolower(trim($node->getAttribute('as')));
                $entry = [
                    'href' => $href,
                    'as' => $as,
                    'crossorigin' => $node->hasAttribute('crossorigin'),
                    'module' => str_contains($rel, ' modulepreload '),
                ];
                $preloads[] = $entry;
                if ($as === 'font') {
                    $push($href, 'font', ['preload' => true]);
                }
            }
            if (str_contains($rel, ' preconnect ') || str_contains($rel, ' dns-prefetch ')) {
                $u = UrlResolver::resolve($href, $pageUrl, $base);
                if ($u !== null) {
                    $preconnects[] = UrlResolver::host($u);
                }
            }
            if (preg_match('/ (shortcut )?icon /', $rel)) {
                $favicon = true;
                $push($href, 'icon');
            }
            if (str_contains($rel, ' apple-touch-icon')) {
                $appleTouch = true;
            }
            if (str_contains($rel, ' manifest ')) {
                $manifest = true;
                $push($href, 'manifest');
            }
        }

        // ── Images (y compris <source> d'une <picture>) ──────────────────
        $imgIndex = 0;
        foreach ($dom->query('//img[not(ancestor::noscript) and not(ancestor::template)]') as $node) {
            $src = $node->getAttribute('src');
            foreach (['data-src', 'data-lazy-src', 'data-original'] as $attr) {
                if (($src === '' || str_starts_with($src, 'data:')) && $node->getAttribute($attr) !== '') {
                    $src = $node->getAttribute($attr);
                }
            }
            if ($src === '' && ($srcset = $node->getAttribute('srcset')) !== '') {
                $src = trim(explode(' ', trim(explode(',', $srcset)[0]))[0]);
            }
            if ($src === '' || str_starts_with($src, 'data:')) {
                continue;
            }
            $push($src, 'image', [
                'index' => $imgIndex++,
                'lazy' => strtolower($node->getAttribute('loading')) === 'lazy' || $node->getAttribute('data-src') !== '',
                'fetchpriority' => strtolower($node->getAttribute('fetchpriority')),
                'width' => (int) $node->getAttribute('width'),
                'height' => (int) $node->getAttribute('height'),
                'alt' => $node->hasAttribute('alt') ? $node->getAttribute('alt') : null,
            ]);
        }

        // ── Iframes, médias ──────────────────────────────────────────────
        $iframesWithoutTitle = 0;
        foreach ($dom->query('//iframe') as $node) {
            $src = $node->getAttribute('src') ?: $node->getAttribute('data-src');
            if (trim($node->getAttribute('title')) === '' && trim($node->getAttribute('aria-label')) === '') {
                $iframesWithoutTitle++;
            }
            if ($src !== '') {
                $push($src, 'iframe', ['lazy' => strtolower($node->getAttribute('loading')) === 'lazy']);
            }
        }
        foreach ($dom->query('//video[@src] | //audio[@src] | //video/source[@src] | //audio/source[@src]') as $node) {
            $push($node->getAttribute('src'), 'media');
        }

        // ── Styles inline ────────────────────────────────────────────────
        $inlineStyleBytes = 0;
        $fontFace = 0;
        $fontFaceNoDisplay = 0;
        $cssImports = 0;
        $styleBlocks = 0;
        foreach ($dom->query('//style') as $node) {
            $css = $node->textContent;
            $styleBlocks++;
            $inlineStyleBytes += strlen($css);
            $cssImports += preg_match_all('/@import\s/i', $css);
            if (preg_match_all('/@font-face\s*\{[^}]*\}/i', $css, $m)) {
                foreach ($m[0] as $block) {
                    $fontFace++;
                    if (! preg_match('/font-display\s*:/i', $block)) {
                        $fontFaceNoDisplay++;
                    }
                }
            }
        }

        // ── Divers ───────────────────────────────────────────────────────
        $ids = [];
        foreach ($dom->query('//*[@id]') as $node) {
            $id = trim($node->getAttribute('id'));
            if ($id !== '') {
                $ids[$id] = ($ids[$id] ?? 0) + 1;
            }
        }
        $duplicateIds = array_filter($ids, fn ($c) => $c > 1);
        arsort($duplicateIds);

        $raw = $dom->raw();

        return [
            'resources' => $resources,
            'preloads' => $preloads,
            'preconnects' => array_values(array_unique($preconnects)),
            'inline' => [
                'scripts' => $inlineScripts,
                'scriptBytes' => $inlineScriptBytes,
                'scriptsWithNonce' => $inlineWithNonce,
                'scriptList' => $inlineHashes,
                'styleBlocks' => $styleBlocks,
                'styleBytes' => $inlineStyleBytes,
                'styleAttributes' => count($dom->query('//*[@style]')),
                'eventHandlers' => count($dom->query('//*[@*[starts-with(name(), "on")]]')),
                'documentWrite' => $documentWrite,
                'unload' => $unload,
                'syncXhr' => $syncXhr,
                'fontFace' => $fontFace,
                'fontFaceWithoutDisplay' => $fontFaceNoDisplay,
                'cssImports' => $cssImports,
            ],
            'domElements' => count($dom->query('//*')),
            'duplicateIds' => array_slice($duplicateIds, 0, 10, true),
            'duplicateIdCount' => count($duplicateIds),
            'forms' => self::forms($dom, $pageUrl, $base),
            'buttonsWithoutName' => self::buttonsWithoutName($dom),
            'iframesWithoutTitle' => $iframesWithoutTitle,
            'positiveTabindex' => count(array_filter($dom->query('//*[@tabindex]'), fn ($n) => (int) $n->getAttribute('tabindex') > 0)),
            'anchors' => self::anchors($dom),
            'emptyHeadings' => count(array_filter($dom->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6'), fn ($n) => trim($n->textContent) === '' && $n->getElementsByTagName('img')->length === 0)),
            'h1Texts' => array_map(fn ($n) => trim(preg_replace('/\s+/u', ' ', $n->textContent)), $dom->query('//h1')),
            'titleCount' => count($dom->query('//title[not(ancestor::*[local-name()="svg"])]')),
            'descriptionCount' => count(array_filter($dom->query('//meta[@name]'), fn ($n) => strtolower($n->getAttribute('name')) === 'description')),
            'doctypeHtml5' => (bool) preg_match('/^\s*(<!--.*?-->\s*)*<!doctype\s+html\s*>/is', $raw),
            'metaRefresh' => count(array_filter($dom->query('//meta[@http-equiv]'), fn ($n) => strtolower($n->getAttribute('http-equiv')) === 'refresh')) > 0,
            'cspMeta' => self::cspMeta($dom),
            'favicon' => $favicon,
            'appleTouchIcon' => $appleTouch,
            'manifest' => $manifest,
            'themeColor' => count(array_filter($dom->query('//meta[@name]'), fn ($n) => strtolower($n->getAttribute('name')) === 'theme-color')) > 0,
            'generator' => self::generator($dom),
        ];
    }

    private static function inHead(DOMElement $node): bool
    {
        for ($p = $node->parentNode; $p instanceof DOMElement; $p = $p->parentNode) {
            $name = strtolower($p->nodeName);
            if ($name === 'head') {
                return true;
            }
            if ($name === 'body') {
                return false;
            }
        }

        return false;
    }

    /**
     * @return array<string, int>
     */
    private static function forms(HtmlDocument $dom, string $pageUrl, string $base): array
    {
        $labelled = [];
        foreach ($dom->query('//label[@for]') as $l) {
            $labelled[trim($l->getAttribute('for'))] = true;
        }

        $withoutLabel = 0;
        $password = 0;
        $passwordNoAutocomplete = 0;
        foreach ($dom->query('//input | //select | //textarea') as $n) {
            $type = strtolower($n->getAttribute('type'));
            if (in_array($type, ['hidden', 'submit', 'button', 'reset', 'image'], true)) {
                continue;
            }
            if ($type === 'password') {
                $password++;
                if ($n->getAttribute('autocomplete') === '') {
                    $passwordNoAutocomplete++;
                }
            }
            $id = trim($n->getAttribute('id'));
            $hasName = ($id !== '' && isset($labelled[$id]))
                || trim($n->getAttribute('aria-label')) !== ''
                || trim($n->getAttribute('aria-labelledby')) !== ''
                || trim($n->getAttribute('title')) !== '';
            if (! $hasName) {
                for ($p = $n->parentNode; $p instanceof DOMElement; $p = $p->parentNode) {
                    if (strtolower($p->nodeName) === 'label') {
                        $hasName = true;
                        break;
                    }
                }
            }
            if (! $hasName) {
                $withoutLabel++;
            }
        }

        $insecure = 0;
        $forms = $dom->query('//form');
        foreach ($forms as $f) {
            $action = trim($f->getAttribute('action'));
            if ($action !== '') {
                $abs = UrlResolver::resolve($action, $pageUrl, $base);
                if ($abs !== null && str_starts_with(strtolower($abs), 'http://')) {
                    $insecure++;
                }
            }
        }

        return [
            'count' => count($forms),
            'inputsWithoutLabel' => $withoutLabel,
            'passwordFields' => $password,
            'passwordNoAutocomplete' => $passwordNoAutocomplete,
            'insecureAction' => $insecure,
        ];
    }

    private static function buttonsWithoutName(HtmlDocument $dom): int
    {
        $count = 0;
        foreach ($dom->query('//button | //*[@role="button"]') as $n) {
            if (trim($n->textContent) !== '' || trim($n->getAttribute('aria-label')) !== ''
                || trim($n->getAttribute('aria-labelledby')) !== '' || trim($n->getAttribute('title')) !== '') {
                continue;
            }
            $named = false;
            foreach ($n->getElementsByTagName('img') as $img) {
                if (trim($img->getAttribute('alt')) !== '') {
                    $named = true;
                }
            }
            foreach ($n->getElementsByTagName('title') as $t) {
                if (trim($t->textContent) !== '') {
                    $named = true;
                }
            }
            if (! $named) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Liens sans texte accessible et ancres génériques.
     *
     * @return array<string, mixed>
     */
    private static function anchors(HtmlDocument $dom): array
    {
        $empty = 0;
        $emptyHrefs = [];
        $generic = [];
        $insecure = 0;
        foreach ($dom->query('//a[@href]') as $a) {
            $href = trim($a->getAttribute('href'));
            if (str_starts_with(strtolower($href), 'http://')) {
                $insecure++;
            }
            $text = trim(preg_replace('/\s+/u', ' ', $a->textContent));
            $name = $text !== '' || trim($a->getAttribute('aria-label')) !== ''
                || trim($a->getAttribute('aria-labelledby')) !== '' || trim($a->getAttribute('title')) !== '';
            if (! $name) {
                foreach ($a->getElementsByTagName('img') as $img) {
                    if (trim($img->getAttribute('alt')) !== '') {
                        $name = true;
                        break;
                    }
                }
            }
            if (! $name) {
                foreach ($a->getElementsByTagName('*') as $child) {
                    if ($child instanceof DOMElement && (trim($child->getAttribute('aria-label')) !== '' || strtolower($child->nodeName) === 'title' && trim($child->textContent) !== '')) {
                        $name = true;
                        break;
                    }
                }
            }
            if (! $name) {
                $empty++;
                if (count($emptyHrefs) < 10) {
                    $emptyHrefs[] = mb_substr($href, 0, 200);
                }

                continue;
            }
            $lower = mb_strtolower(trim($text, " \t\n\r\0\x0B.…→›»>"), 'UTF-8');
            if (in_array($lower, self::GENERIC_ANCHORS, true)) {
                $generic[$lower] = ($generic[$lower] ?? 0) + 1;
            }
        }

        return ['empty' => $empty, 'emptyHrefs' => $emptyHrefs, 'generic' => $generic, 'insecure' => $insecure];
    }

    private static function cspMeta(HtmlDocument $dom): ?string
    {
        foreach ($dom->query('//meta[@http-equiv]') as $n) {
            if (strtolower($n->getAttribute('http-equiv')) === 'content-security-policy') {
                return $n->getAttribute('content');
            }
        }

        return null;
    }

    private static function generator(HtmlDocument $dom): string
    {
        foreach ($dom->query('//meta[@name]') as $n) {
            if (strtolower($n->getAttribute('name')) === 'generator') {
                return mb_substr(trim($n->getAttribute('content')), 0, 120);
            }
        }

        return '';
    }
}
