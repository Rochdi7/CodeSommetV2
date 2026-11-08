<?php

namespace App\Services\Audit;

/**
 * Vitesse estimée sans navigateur ni API.
 *
 * Simulation réseau inspirée de Lighthouse (profil mobile « 4G lente » :
 * RTT 150 ms, débit 1,6 Mbit/s) appliquée aux faits mesurés : temps de
 * réponse réel du serveur, poids réel du HTML compressé, poids déclaré de
 * chaque ressource bloquante et de l'image principale. Le score final
 * reprend les courbes log-normales et les seuils de Lighthouse.
 *
 * C'est une ESTIMATION : elle ignore le temps CPU réel (exécution du
 * JavaScript) et les ressources découvertes après exécution. Elle est
 * affichée comme telle et remplacée par la mesure Google (PageSpeed / CrUX)
 * dès que celle-ci est disponible.
 */
final class SpeedEstimator
{
    public const RTT_MS = 150;

    public const BYTES_PER_MS = 204.8; // 1 638,4 kbit/s

    /** Tailles supposées lorsque le serveur ne déclare pas Content-Length. */
    private const ASSUMED = ['style' => 30_000, 'script' => 60_000, 'image' => 120_000, 'font' => 35_000];

    /**
     * @param  array<string, int|null>  $timing  HttpAnalyzer::timing
     * @param  list<array<string, mixed>>  $resources  ressources + statut sondé
     * @param  array<string, mixed>  $inv
     * @return array<string, mixed>
     */
    public static function estimate(string $pageUrl, array $timing, int $htmlBytes, int $htmlTransferBytes, array $resources, array $inv): array
    {
        $rtt = self::RTT_MS;
        $pageHost = UrlResolver::host($pageUrl);
        $preconnected = array_flip($inv['preconnects'] ?? []);
        $assumed = 0;

        $size = function (array $r) use (&$assumed): int {
            if (is_int($r['bytes'] ?? null) && $r['bytes'] > 0) {
                return self::transfer($r);
            }
            $assumed++;

            return self::ASSUMED[$r['type']] ?? 30_000;
        };
        $connect = fn (string $host) => $host === $pageHost ? 0 : (isset($preconnected[$host]) ? $rtt : 3 * $rtt);

        // Temps serveur mesuré (hors réseau) ; à défaut, rien n'est inventé.
        $server = $timing['server'] ?? null;
        $serverMeasured = is_int($server);
        $server = $serverMeasured ? $server : 0;

        // ── Document ─────────────────────────────────────────────────────
        $documentMs = 4 * $rtt + $server + (int) round($htmlTransferBytes / self::BYTES_PER_MS);

        // ── Chemin critique : CSS + JS bloquants du <head> ──────────────
        $blocking = array_values(array_filter($resources, fn ($r) => ($r['blocking'] ?? false) && in_array($r['type'], ['style', 'script'], true) && (int) ($r['status'] ?? 200) < 400));
        $hosts = [];
        $blockingBytes = 0;
        foreach ($blocking as $r) {
            $hosts[$r['host']] = true;
            $blockingBytes += $size($r);
        }
        $setup = 0;
        foreach (array_keys($hosts) as $h) {
            $setup = max($setup, $connect($h));
        }
        $criticalMs = $blocking === [] ? 0 : $setup + $rtt + (int) round($blockingBytes / self::BYTES_PER_MS);
        $criticalMs += ($inv['inline']['cssImports'] ?? 0) > 0 ? $rtt : 0;

        // Polices sans font-display: swap : le texte reste invisible le temps
        // du téléchargement.
        $fontDelay = 0;
        $usesWebFonts = ($inv['inline']['fontFace'] ?? 0) > 0 || array_filter($resources, fn ($r) => $r['type'] === 'font') !== []
            || array_filter($resources, fn ($r) => $r['type'] === 'style' && str_contains($r['url'], 'fonts.googleapis.com')) !== [];
        $googleNoSwap = array_filter($resources, fn ($r) => $r['type'] === 'style' && str_contains($r['url'], 'fonts.googleapis.com') && ! str_contains($r['url'], 'display=')) !== [];
        if ($usesWebFonts && (($inv['inline']['fontFaceWithoutDisplay'] ?? 0) > 0 || $googleNoSwap)) {
            $fontDelay = $rtt + (int) round(35_000 / self::BYTES_PER_MS);
        }

        $fcp = $documentMs + $criticalMs + 100 + $fontDelay;

        // ── Image principale (candidate LCP) ─────────────────────────────
        $lcpImage = null;
        foreach ($resources as $r) {
            if ($r['type'] !== 'image' || ($r['index'] ?? 99) > 3 || (int) ($r['status'] ?? 200) >= 400) {
                continue;
            }
            $ext = strtolower(pathinfo((string) parse_url($r['url'], PHP_URL_PATH), PATHINFO_EXTENSION));
            if (in_array($ext, ['svg', 'ico', 'gif'], true)) {
                continue;
            }
            $w = (int) ($r['width'] ?? 0);
            if ($w > 0 && $w < 300) {
                continue; // logo, pictogramme
            }
            if (is_int($r['bytes'] ?? null) && $r['bytes'] < 8_000) {
                continue;
            }
            $lcpImage = $r;
            break;
        }

        $lcp = $fcp;
        if ($lcpImage !== null) {
            $imgMs = $documentMs + $connect($lcpImage['host']) + $rtt + (int) round($size($lcpImage) / self::BYTES_PER_MS);
            if ($lcpImage['lazy'] ?? false) {
                $imgMs += $criticalMs + 2 * $rtt; // découverte après la mise en page
            }
            $lcp = max($fcp, $imgMs + 50);
        }

        // ── Poids par type ───────────────────────────────────────────────
        $weights = ['html' => ['count' => 1, 'bytes' => $htmlTransferBytes]];
        $unknown = 0;
        $unprobed = 0;
        $requests = 1;
        $thirdParty = [];
        $jsBytes = 0;
        foreach ($resources as $r) {
            if ($r['type'] === 'iframe') {
                continue;
            }
            $requests++;
            $key = in_array($r['type'], ['script', 'style', 'image', 'font'], true) ? $r['type'] : 'other';
            $weights[$key] ??= ['count' => 0, 'bytes' => 0];
            $weights[$key]['count']++;
            if (($r['status'] ?? null) === null) {
                $unprobed++;
            } elseif (is_int($r['bytes'] ?? null)) {
                $weights[$key]['bytes'] += self::transfer($r);
                if ($r['type'] === 'script') {
                    $jsBytes += self::transfer($r);
                }
            } else {
                $unknown++;
            }
            if (! ($r['firstParty'] ?? true)) {
                $thirdParty[$r['host']] = ($thirdParty[$r['host']] ?? 0) + 1;
            }
        }
        $jsBytes += (int) ($inv['inline']['scriptBytes'] ?? 0);
        $totalBytes = array_sum(array_column($weights, 'bytes'));
        arsort($thirdParty);

        // ── Score (courbes Lighthouse v10, mobile) ───────────────────────
        $fcpScore = self::logNormal($fcp, 1800, 3000);
        $lcpScore = self::logNormal($lcp, 2500, 4000);
        $jsScore = self::logNormal(max(1, $jsBytes / 1024), 150, 500);
        $images = array_filter($resources, fn ($r) => $r['type'] === 'image' && ($r['index'] ?? 99) < 10);
        $noDims = count(array_filter($images, fn ($r) => (int) ($r['width'] ?? 0) === 0 || (int) ($r['height'] ?? 0) === 0));
        $clsScore = $noDims === 0 ? 1.0 : ($noDims <= 2 ? 0.6 : 0.25);
        if ($fontDelay > 0) {
            $clsScore = max(0, $clsScore - 0.15);
        }
        $score = (int) round(100 * (0.15 * $fcpScore + 0.35 * $lcpScore + 0.30 * $jsScore + 0.20 * $clsScore));

        return [
            'model' => 'Simulation mobile 4G (RTT 150 ms, 1,6 Mbit/s) à partir des mesures réelles du serveur et des poids déclarés des fichiers.',
            'serverMeasured' => $serverMeasured,
            'timing' => $timing,
            'fcpMs' => $fcp,
            'lcpMs' => $lcp,
            'score' => max(0, min(100, $score)),
            'parts' => [
                'fcp' => round($fcpScore, 2),
                'lcp' => round($lcpScore, 2),
                'js' => round($jsScore, 2),
                'cls' => round($clsScore, 2),
            ],
            'lcpImage' => $lcpImage !== null ? ['url' => $lcpImage['url'], 'bytes' => $lcpImage['bytes'] ?? null, 'lazy' => (bool) ($lcpImage['lazy'] ?? false)] : null,
            'blockingCount' => count($blocking),
            'blockingBytes' => $blockingBytes,
            'fontDelay' => $fontDelay > 0,
            'htmlBytes' => $htmlBytes,
            'htmlTransferBytes' => $htmlTransferBytes,
            'weights' => $weights,
            'totalBytes' => $totalBytes,
            'unknownSizes' => $unknown,
            'unprobed' => $unprobed,
            'assumedSizes' => $assumed,
            'requests' => $requests,
            'jsBytes' => $jsBytes,
            'thirdPartyDomains' => array_slice($thirdParty, 0, 15, true),
            'thirdPartyCount' => count($thirdParty),
            'imagesWithoutDimensions' => $noDims,
        ];
    }

    /**
     * Octets réellement transférés : la taille sondée est la taille non
     * compressée ; un CSS/JS servi en gzip/br en transfère ~30 %.
     */
    public static function transfer(array $r): int
    {
        if (is_int($r['transferBytes'] ?? null) && $r['transferBytes'] > 0) {
            return $r['transferBytes']; // mesuré (GET compressé)
        }
        $bytes = (int) ($r['bytes'] ?? 0);
        $compressible = in_array($r['type'], ['script', 'style', 'manifest'], true)
            || str_contains(strtolower((string) ($r['contentType'] ?? '')), 'svg');

        // Non mesuré (null, fichiers tiers) : les CDN compressent toujours.
        return $compressible && ($r['encoding'] ?? null) !== ''
            ? (int) round($bytes * 0.3)
            : $bytes;
    }

    /**
     * Score log-normal de Lighthouse : 0,9 au seuil p10, 0,5 à la médiane.
     */
    public static function logNormal(float $value, float $p10, float $median): float
    {
        if ($value <= 0) {
            return 1.0;
        }
        $inverseErfcOneFifth = 0.9061938024368232;
        $standardized = log($value / $median) * $inverseErfcOneFifth / -log($p10 / $median);
        $score = (1 - self::erf($standardized)) / 2;

        return max(0.0, min(1.0, $score));
    }

    private static function erf(float $x): float
    {
        // Abramowitz & Stegun 7.1.26 (erreur < 1,5e-7).
        $sign = $x < 0 ? -1 : 1;
        $x = abs($x);
        $t = 1 / (1 + 0.3275911 * $x);
        $y = 1 - ((((1.061405429 * $t - 1.453152027) * $t + 1.421413741) * $t - 0.284496736) * $t + 0.254829592) * $t * exp(-$x * $x);

        return $sign * $y;
    }
}
