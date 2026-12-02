<?php

namespace App\Support;

/**
 * Marque les liens sortants d'un contenu HTML comme rémunérés
 * (rel="sponsored noopener"), conformément aux règles Google sur les liens.
 * Appliqué à l'affichage, pour survivre aux modifications dans l'éditeur.
 */
class SponsoredLinks
{
    public static function apply(string $html): string
    {
        $ownHosts = array_filter([
            self::host((string) config('app.url')),
            'codesommet.com',
        ]);

        return (string) preg_replace_callback('/<a\b[^>]*>/i', function (array $m) use ($ownHosts) {
            $tag = $m[0];

            if (! preg_match('/\bhref\s*=\s*(["\'])(.*?)\1/i', $tag, $href)) {
                return $tag;
            }
            $host = self::host(html_entity_decode($href[2]));
            if ($host === null || in_array($host, $ownHosts, true)) {
                return $tag; // lien relatif, ancre, mailto ou interne
            }

            if (preg_match('/\brel\s*=\s*(["\'])(.*?)\1/i', $tag, $rel)) {
                $values = preg_split('/\s+/', strtolower(trim($rel[2]))) ?: [];
                $values = array_values(array_unique(array_filter(array_merge($values, ['sponsored', 'noopener']))));

                return str_replace($rel[0], 'rel="'.implode(' ', $values).'"', $tag);
            }

            return substr($tag, 0, -1).' rel="sponsored noopener">';
        }, $html);
    }

    private static function host(string $url): ?string
    {
        if (! preg_match('#^(?:https?:)?//#i', $url)) {
            return null;
        }
        $host = parse_url(str_starts_with($url, '//') ? 'https:'.$url : $url, PHP_URL_HOST);

        return $host ? preg_replace('/^www\./', '', strtolower($host)) : null;
    }
}
