<?php

namespace App\Services\Audit;

use App\Services\Analysis\SiteAnalysis;
use App\Services\HtmlDocument;
use App\Services\SafeHttpFetcher;
use App\Services\SafeUrlValidator;
use Illuminate\Support\Facades\Cache;

/**
 * Audit complet de l'Analyseur de site, au-delà du pipeline partagé :
 *
 *   - sonde (HEAD) chaque fichier chargé par la page : 404, poids, cache,
 *     compression ;
 *   - sonde les liens internes et externes : liens cassés, redirections ;
 *   - vérifie les variantes http:// et www, la vraie page 404, llms.txt,
 *     l'URL canonique, l'image de partage ;
 *   - lit le certificat TLS ;
 *   - en déduit erreurs console, vitesse estimée, mots-clés, technologies.
 *
 * Réservé à l'Analyseur de site (les autres outils n'en paient pas le coût)
 * et mis en cache 15 minutes, comme le pipeline. Les requêtes sortantes sont
 * plafonnées (≈ 100 HEAD, 10 en parallèle, échéance globale de 14 s).
 */
class SiteAudit
{
    public const CACHE_TTL = 900;

    private const PROBE_CAPS = ['script' => 25, 'style' => 15, 'image' => 25, 'font' => 6, 'icon' => 3, 'manifest' => 1, 'media' => 3];

    private const MAX_INTERNAL_LINKS = 25;

    private const MAX_EXTERNAL_LINKS = 15;

    private const BUDGET_SECONDS = 25.0;

    public function __construct(
        private SafeHttpFetcher $fetcher,
        private SafeUrlValidator $validator,
        private CertificateInspector $certificates,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function run(SiteAnalysis $analysis): array
    {
        $key = 'site-audit:v1:' . sha1($analysis->url);
        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        // Analyse servie depuis le cache : le HTML brut n'y est pas conservé.
        $html = $analysis->html !== ''
            ? $analysis->html
            : $this->fetcher->getBody($analysis->url, 20, ['Accept' => 'text/html,application/xhtml+xml,*/*;q=0.8']);

        $facts = $this->build($analysis, $html);
        Cache::put($key, $facts, self::CACHE_TTL);

        return $facts;
    }

    /**
     * @return array<string, mixed>
     */
    private function build(SiteAnalysis $a, string $html): array
    {
        $url = $a->url;
        $dom = HtmlDocument::fromHtml($html);
        $inv = ResourceInventory::collect($dom, $url);

        $p = parse_url($url);
        $scheme = strtolower($p['scheme'] ?? 'https');
        $host = strtolower($p['host'] ?? '');
        $origin = $scheme . '://' . $host . (isset($p['port']) ? ':' . $p['port'] : '');
        $pathQuery = ($p['path'] ?? '/') . (isset($p['query']) ? '?' . $p['query'] : '');
        $isIp = filter_var($host, FILTER_VALIDATE_IP) !== false;
        $https = $scheme === 'https';

        // ── Sélection des sondes ─────────────────────────────────────────
        $probeUrls = [];
        $perType = [];
        foreach ($inv['resources'] as $r) {
            $cap = self::PROBE_CAPS[$r['type']] ?? 0;
            if (($perType[$r['type']] ?? 0) >= $cap) {
                continue;
            }
            $perType[$r['type']] = ($perType[$r['type']] ?? 0) + 1;
            $probeUrls[] = $r['url'];
        }

        [$internal, $external] = $this->pickLinks($a, $url);

        $extras = array_filter([
            'self' => $url,
            'http' => $https ? 'http://' . $host . (isset($p['port']) ? ':' . $p['port'] : '') . $pathQuery : null,
            'www' => $isIp || $host === '' ? null : $scheme . '://' . (str_starts_with($host, 'www.') ? substr($host, 4) : 'www.' . $host) . '/',
            'notFound' => $origin . '/cs-audit-404-' . substr(sha1($url), 0, 10),
            'favicon' => $inv['favicon'] ? null : $origin . '/favicon.ico',
            'llms' => $origin . '/llms.txt',
            'canonical' => $this->canonicalToProbe($a, $url),
            'ogImage' => isset($a->social['og:image']) ? UrlResolver::resolve((string) $a->social['og:image'], $url) : null,
        ]);
        foreach ($extras as $k => $u) {
            if ($k !== 'self') {
                $probeUrls[] = $u;
            }
        }

        // Budget global : l'audit ne dépasse jamais ~25 s, même face à un
        // serveur lent.
        $started = microtime(true);
        $left = fn (float $max) => max(1.0, min($max, self::BUDGET_SECONDS - (microtime(true) - $started)));

        // 1. La page seule, avant toute rafale : temps de réponse propre.
        $stage = [];
        $mark = function (string $name) use (&$stage, $started): void {
            $stage[$name] = (int) round((microtime(true) - $started) * 1000) - array_sum($stage);
        };
        $probes = $this->fetcher->probe([$url], 8, $left(9.0), 1);
        $mark('self');
        // 2. Fichiers de la page (souvent statiques, servis par le CDN) et
        //    liens externes (hôtes variés).
        $probes += $this->fetcher->probe(array_merge($probeUrls, array_column($external, 'url')), 6, $left(12.0), 8);
        $mark('resources');
        // 3. Liens internes : pages dynamiques du même serveur, donc peu de
        //    requêtes simultanées pour ne pas saturer un hébergement
        //    mutualisé (faux « 500 »). Liens externes : hôtes variés.
        $probes += $this->fetcher->probe(array_column($internal, 'url'), 6, $left(9.0), 4);
        $mark('internal');

        // 4. Contre-vérification : 5xx, 429 et délais dépassés sont souvent
        //    passagers. Rien n'est déclaré cassé sans un second essai, une
        //    requête à la fois, après une courte pause.
        $suspect = [];
        foreach ($probes as $u => $pr) {
            $st = (int) $pr['status'];
            if (($st >= 500 && $st <= 599) || $st === 429 || ($st === 0 && in_array($pr['error'], ['timeout', 'unreachable'], true))) {
                $suspect[] = $u;
            }
        }
        if ($suspect !== [] && self::BUDGET_SECONDS - (microtime(true) - $started) > 3) {
            usleep(500_000);
            foreach ($this->fetcher->probe(array_slice($suspect, 0, 12), 6, $left(8.0), 1) as $u => $pr) {
                // Toujours en échec : on garde le second résultat ; sans
                // réponse : statut inconnu, jamais « cassé ».
                $probes[$u] = (int) $pr['status'] > 0 ? $pr : ['status' => null, 'error' => 'unverified'] + $pr;
            }
            foreach (array_slice($suspect, 12) as $u) {
                $probes[$u] = ['status' => null, 'error' => 'unverified'] + $probes[$u];
            }
        }

        $mark('recheck');

        // Tailles manquantes (Content-Length absent sur HEAD) : Content-Range.
        $noSize = [];
        foreach ($inv['resources'] as $r) {
            $pr = $probes[$r['url']] ?? null;
            if ($pr !== null && (int) $pr['status'] === 200 && $pr['bytes'] === null && in_array($r['type'], ['image', 'font'], true) && count($noSize) < 20) {
                $noSize[] = $r['url'];
            }
        }
        foreach ($this->fetcher->probeSizes($noSize, 5, $left(6.0)) as $u => $bytes) {
            $probes[$u]['bytes'] = $bytes;
        }

        $mark('sizes');

        // Compression réelle du document et des CSS/JS du site : un GET en
        // annonçant gzip/br donne l'encodage et le poids réellement
        // transféré (la première passe demande identity pour les tailles).
        $textAssets = [];
        foreach ($inv['resources'] as $r) {
            if (in_array($r['type'], ['script', 'style'], true) && $r['firstParty'] && (int) ($probes[$r['url']]['status'] ?? 0) === 200 && count($textAssets) < 12) {
                $textAssets[] = $r['url'];
            }
        }
        $gzipped = $this->fetcher->probeGet(array_merge([$url], $textAssets), ['Accept-Encoding' => 'gzip, deflate, br'], 6, $left(8.0), 6);
        $encodings = [];
        $transfer = [];
        foreach ($gzipped as $u => $pr) {
            if ((int) $pr['status'] === 200) {
                $encodings[$u] = strtolower((string) ($pr['headers']['content-encoding'] ?? ''));
                if (is_int($pr['bytes'])) {
                    $transfer[$u] = $pr['bytes'];
                }
            }
        }
        $mark('encoding');

        // ── Ressources enrichies du statut sondé ─────────────────────────
        $resources = [];
        foreach ($inv['resources'] as $r) {
            $pr = $probes[$r['url']] ?? null;
            $resources[] = $r + [
                'status' => $pr['status'] ?? null,
                'bytes' => $pr['bytes'] ?? ($transfer[$r['url']] ?? null),
                // '' = servi sans compression ; null = non mesuré.
                'encoding' => $encodings[$r['url']] ?? null,
                'transferBytes' => $transfer[$r['url']] ?? null,
                'cacheControl' => $pr['headers']['cache-control'] ?? null,
                'expires' => $pr['headers']['expires'] ?? null,
                'contentType' => $pr['headers']['content-type'] ?? null,
                'probed' => $pr !== null && ($pr['error'] ?? null) === null,
            ];
        }

        $linkResult = function (array $l) use ($probes): array {
            $pr = $probes[$l['url']] ?? [];

            return $l + ['status' => $pr['status'] ?? null, 'location' => $pr['location'] ?? null, 'error' => $pr['error'] ?? null];
        };
        $internal = array_map($linkResult, $internal);
        $external = array_map($linkResult, $external);

        $extraResults = [];
        foreach ($extras as $k => $u) {
            $extraResults[$k] = ['url' => $u] + ($probes[$u] ?? ['status' => null, 'error' => 'skipped']);
        }

        // ── Compression du document ──────────────────────────────────────
        $encoding = $encodings[$url] ?? null;
        $htmlBytes = strlen($html);
        $gzip = function_exists('gzencode') ? strlen((string) gzencode($html, 6)) : (int) round($htmlBytes * 0.3);
        $compressed = $encoding !== null && $encoding !== '';
        $htmlTransfer = $encoding === '' ? $htmlBytes : ($encoding === 'br' ? (int) round($gzip * 0.85) : $gzip);

        // ── Certificat ───────────────────────────────────────────────────
        $certificate = null;
        if ($https) {
            try {
                $ips = $this->validator->validate($origin . '/')['ips'] ?? [];
                $certificate = $this->certificates->inspect($host, $ips);
            } catch (\Throwable) {
                $certificate = null;
            }
        }

        $mark('certificate');
        $headers = (array) ($a->http['headers'] ?? []);
        $h1 = $inv['h1Texts'][0] ?? '';

        $tech = TechDetector::detect($html, $headers, $resources, (string) $inv['generator']);

        return [
            'version' => 1,
            'url' => $url,
            'inventory' => array_diff_key($inv, array_flip(['resources'])),
            'resources' => $resources,
            'links' => [
                'internal' => $internal,
                'external' => $external,
                'internalTotal' => count(array_filter($a->links, fn ($l) => ($l['internal'] ?? false) === true)),
                'externalTotal' => count(array_filter($a->links, fn ($l) => ($l['type'] ?? '') === 'external')),
            ],
            'extras' => $extraResults,
            'compression' => ['encoding' => $encoding, 'compressed' => $compressed, 'htmlBytes' => $htmlBytes, 'gzipBytes' => $gzip],
            'certificate' => $certificate,
            'keywords' => KeywordAnalysis::analyze(self::readableText($html), (string) ($a->meta['title'] ?? ''), $h1, (string) ($a->meta['description'] ?? ''), $url),
            'serp' => SerpPreview::build((string) ($a->meta['title'] ?? ''), (string) ($a->meta['description'] ?? ''), $url),
            'tech' => $tech,
            'console' => ConsolePredictor::predict($url, $inv, $resources, $headers, $extraResults['favicon'] ?? null, (array) ($a->rendered['consoleErrors'] ?? [])),
            'consoleRendered' => (bool) ($a->rendered['success'] ?? false),
            'speed' => SpeedEstimator::estimate($url, (int) ($extraResults['self']['status'] ?? 0) === 200 ? (array) ($extraResults['self']['timing'] ?? []) : [], $htmlBytes, $htmlTransfer, $resources, $inv),
            'caching' => $this->cachingFacts($resources),
            'timings' => $stage,
        ];
    }

    /**
     * @return array{0: list<array<string, mixed>>, 1: list<array<string, mixed>>}
     */
    private function pickLinks(SiteAnalysis $a, string $pageUrl): array
    {
        $self = rtrim(strtok($pageUrl, '#'), '/');
        $internal = [];
        $external = [];
        $seen = [];

        foreach ($a->links as $l) {
            $abs = (string) ($l['absolute'] ?? '');
            if (! preg_match('#^https?://#i', $abs)) {
                continue;
            }
            $abs = (string) strtok($abs, '#');
            if (rtrim($abs, '/') === $self || isset($seen[$abs])) {
                continue;
            }
            if (preg_match('#/(logout|deconnexion|wp-login\.php|cart/add|add-to-cart)#i', $abs) || str_contains($abs, 'add-to-cart=')) {
                continue; // jamais d'action à effet de bord
            }
            $seen[$abs] = true;
            // Réseaux sociaux : ils refusent les robots (999, 429, 302 vers
            // la connexion) — impossible de conclure, on ne les sonde pas.
            if (! ($l['internal'] ?? false) && preg_match('#^https?://([a-z0-9-]+\.)*(facebook|fb|instagram|linkedin|twitter|x|tiktok|pinterest|threads)\.(com|me|net)/#i', $abs)) {
                continue;
            }
            $entry = ['url' => $abs, 'text' => mb_substr((string) ($l['text'] ?? ''), 0, 80), 'nofollow' => (bool) ($l['nofollow'] ?? false)];

            if ($l['internal'] ?? false) {
                if (count($internal) < self::MAX_INTERNAL_LINKS) {
                    $internal[] = $entry;
                }
            } elseif (count($external) < self::MAX_EXTERNAL_LINKS) {
                $external[] = $entry;
            }
        }

        return [$internal, $external];
    }

    private function canonicalToProbe(SiteAnalysis $a, string $url): ?string
    {
        $canonical = (string) ($a->meta['canonical'] ?? '');
        if ($canonical === '') {
            return null;
        }
        $abs = UrlResolver::resolve($canonical, $url);
        if ($abs === null || rtrim($abs, '/') === rtrim($url, '/')) {
            return null;
        }

        return $abs;
    }

    /**
     * Fichiers statiques du site sans mise en cache navigateur durable, et
     * fichiers texte servis sans compression.
     *
     * @param  list<array<string, mixed>>  $resources
     * @return array<string, mixed>
     */
    private function cachingFacts(array $resources): array
    {
        $static = 0;
        $poorCache = [];
        $uncompressed = [];
        $heavyImages = [];

        foreach ($resources as $r) {
            if ((int) ($r['status'] ?? 0) !== 200) {
                continue;
            }
            if (in_array($r['type'], ['script', 'style', 'image', 'font'], true) && ($r['firstParty'] ?? false)) {
                $static++;
                if (self::cacheSeconds((string) ($r['cacheControl'] ?? ''), (string) ($r['expires'] ?? '')) < 604800) {
                    $poorCache[] = $r['url'];
                }
            }
            if (in_array($r['type'], ['script', 'style'], true) && is_int($r['bytes']) && $r['bytes'] > 2048 && ($r['encoding'] ?? null) === '') {
                $uncompressed[] = ['url' => $r['url'], 'bytes' => $r['bytes']];
            }
            if ($r['type'] === 'image' && is_int($r['bytes']) && $r['bytes'] > 300_000) {
                $heavyImages[] = ['url' => $r['url'], 'bytes' => $r['bytes']];
            }
        }
        usort($heavyImages, fn ($x, $y) => $y['bytes'] <=> $x['bytes']);

        return [
            'staticChecked' => $static,
            'poorCache' => $poorCache,
            'uncompressed' => $uncompressed,
            'heavyImages' => $heavyImages,
        ];
    }

    /**
     * Texte visible découpé par blocs (une ligne par paragraphe, titre,
     * élément de liste…) : sans cela, « Next.js » et « React » dans deux
     * badges voisins fusionnent en « jsreact » et les phrases n'ont plus
     * de fin.
     */
    public static function readableText(string $html): string
    {
        $html = preg_replace('#<(script|style|noscript|template|svg|head|iframe|select)\b[^>]*>.*?</\1\s*>#is', ' ', $html) ?? $html;
        $html = preg_replace('#<!--.*?-->#s', ' ', $html) ?? $html;
        $html = preg_replace('#</?(p|div|li|ul|ol|h[1-6]|br|tr|td|th|section|article|header|footer|nav|aside|main|blockquote|figcaption|figure|dt|dd|button|label|option|form|table|hr)\b[^>]*>#i', "\n", $html) ?? $html;
        $html = preg_replace('#<[^>]+>#', ' ', $html) ?? $html;
        $text = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t\x{00A0}]+/u', ' ', $text) ?? $text;
        $lines = array_filter(array_map('trim', explode("\n", $text)), fn ($l) => $l !== '');

        return mb_substr(implode("\n", $lines), 0, 60000, 'UTF-8');
    }

    public static function cacheSeconds(string $cacheControl, string $expires): int
    {
        $cc = strtolower($cacheControl);
        if (str_contains($cc, 'immutable')) {
            return PHP_INT_MAX;
        }
        if (str_contains($cc, 'no-store') || str_contains($cc, 'no-cache')) {
            return 0;
        }
        if (preg_match('/(?:^|[,\s])max-age\s*=\s*(\d+)/', $cc, $m)) {
            return (int) $m[1];
        }
        if ($expires !== '' && ($t = strtotime($expires)) !== false) {
            return max(0, $t - time());
        }

        return 0;
    }
}
