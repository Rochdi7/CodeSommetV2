<?php

namespace App\Services\Audit;

/**
 * Résolution d'URL relatives (href, src) par rapport à la page analysée,
 * en tenant compte d'un éventuel <base href>.
 */
final class UrlResolver
{
    public static function resolve(string $href, string $pageUrl, string $baseHref = ''): ?string
    {
        $href = trim(html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($href === '' || str_starts_with($href, '#') || preg_match('#^(data|blob|javascript|mailto|tel|about):#i', $href)) {
            return null;
        }

        $base = $pageUrl;
        if ($baseHref !== '' && ($b = self::resolve($baseHref, $pageUrl)) !== null) {
            $base = $b;
        }

        if (preg_match('#^https?://#i', $href)) {
            return $href;
        }
        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $href)) {
            return null; // autre schéma (ftp:, whatsapp:…)
        }

        $p = parse_url($base);
        if (! isset($p['host'])) {
            return null;
        }
        $scheme = $p['scheme'] ?? 'https';
        $origin = $scheme . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '');

        if (str_starts_with($href, '//')) {
            return $scheme . ':' . $href;
        }
        if (str_starts_with($href, '/')) {
            return $origin . self::normalizePath($href);
        }
        if (str_starts_with($href, '?')) {
            return $origin . ($p['path'] ?? '/') . $href;
        }

        $path = $p['path'] ?? '/';
        $dir = substr($path, 0, (int) strrpos($path, '/') + 1);

        return $origin . self::normalizePath($dir . $href);
    }

    public static function host(string $url): string
    {
        return strtolower((string) parse_url($url, PHP_URL_HOST));
    }

    /**
     * Domaine « enregistrable » approximatif (deux derniers labels, trois
     * pour les suffixes du type co.uk / com.br / co.ma) : sert à distinguer
     * un sous-domaine du site (cdn.exemple.com) d'un tiers.
     */
    public static function site(string $host): string
    {
        $host = preg_replace('/^www\./', '', strtolower($host));
        $labels = explode('.', $host);
        $n = count($labels);
        if ($n <= 2) {
            return $host;
        }
        $sld = $labels[$n - 2];
        $take = (strlen($sld) <= 3 && in_array($sld, ['co', 'com', 'net', 'org', 'gov', 'ac', 'edu', 'gouv', 'ne', 'or'], true)) ? 3 : 2;

        return implode('.', array_slice($labels, -$take));
    }

    private static function normalizePath(string $path): string
    {
        $query = '';
        if (($q = strpos($path, '?')) !== false) {
            $query = substr($path, $q);
            $path = substr($path, 0, $q);
        }
        if (($h = strpos($path, '#')) !== false) {
            $path = substr($path, 0, $h);
        }
        if (($h = strpos($query, '#')) !== false) {
            $query = substr($query, 0, $h);
        }

        $out = [];
        foreach (explode('/', $path) as $i => $seg) {
            if ($seg === '..') {
                if (count($out) > 1) {
                    array_pop($out);
                }
            } elseif ($seg !== '.' && ($seg !== '' || $i === 0)) {
                $out[] = $seg;
            }
        }
        $norm = implode('/', $out);
        if (str_ends_with($path, '/') && ! str_ends_with($norm, '/')) {
            $norm .= '/';
        }

        return ($norm === '' ? '/' : (str_starts_with($norm, '/') ? $norm : '/' . $norm)) . $query;
    }
}
