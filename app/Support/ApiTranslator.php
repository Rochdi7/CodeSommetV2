<?php

namespace App\Support;

/**
 * Traduction des résultats d'outils (API JSON) au moment de la réponse.
 *
 * Les messages des outils sont produits en français par le code serveur (y
 * compris dans des jobs en file d'attente et des résultats mis en cache, donc
 * sans connaissance de la langue du visiteur). Pour un visiteur EN, chaque
 * chaîne du JSON est passée dans un dictionnaire FR → EN :
 *
 *   lang/<locale>/api/*.php  →  ['exact' => [fr => en], 'patterns' => [fr => en]]
 *
 * - exact    : correspondance de la chaîne entière (espaces de bord conservés).
 * - patterns : gabarits avec marqueurs {nom} — « Titre trop long ({n} caractères) »
 *              → « Title too long ({n} characters) ». Les valeurs capturées sont
 *              elles-mêmes retraduites (fragments français imbriqués).
 *
 * Le français n'est jamais modifié : sans dictionnaire (locale fr) rien ne change.
 */
class ApiTranslator
{
    /** @var array<string, array{exact: array<string,string>, buckets: array<string, list<array{0:string,1:string}>>}> */
    private static array $cache = [];

    public static function translateDeep(mixed $data, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();
        if ($locale === config('localization.default', 'fr')) {
            return $data;
        }

        if (is_array($data)) {
            foreach ($data as $k => $v) {
                $data[$k] = self::translateDeep($v, $locale);
            }

            return $data;
        }

        return is_string($data) ? self::translate($data, $locale) : $data;
    }

    public static function translate(string $s, ?string $locale = null, int $depth = 0): string
    {
        $locale ??= app()->getLocale();
        if ($s === '' || $depth > 3 || ! preg_match('/\p{L}{2}/u', $s)) {
            return $s;
        }

        $dict = self::dictionary($locale);
        if ($dict === null) {
            return $s;
        }

        if (isset($dict['exact'][$s])) {
            return $dict['exact'][$s];
        }

        $trimmed = trim($s);
        if ($trimmed !== $s && isset($dict['exact'][$trimmed])) {
            return str_replace($trimmed, $dict['exact'][$trimmed], $s);
        }

        foreach (self::candidates($dict, $trimmed) as [$regex, $target]) {
            if (preg_match($regex, $trimmed, $m)) {
                $out = preg_replace_callback('/\{(\w+)\}/', function ($p) use ($m, $locale, $depth) {
                    return array_key_exists($p[1], $m) ? self::translate($m[$p[1]], $locale, $depth + 1) : $p[0];
                }, $target);

                return $trimmed === $s ? $out : str_replace($trimmed, $out, $s);
            }
        }

        return $s;
    }

    /** Gabarits dont le préfixe littéral correspond au début de la chaîne (+ ceux qui commencent par un marqueur). */
    private static function candidates(array $dict, string $s): array
    {
        $key = self::bucketKey($s);

        return array_merge($dict['buckets'][$key] ?? [], $dict['buckets'][''] ?? []);
    }

    private static function bucketKey(string $prefix): string
    {
        return mb_strtolower(mb_substr($prefix, 0, 3));
    }

    private static function dictionary(string $locale): ?array
    {
        if (array_key_exists($locale, self::$cache)) {
            return self::$cache[$locale];
        }

        $files = glob(lang_path("{$locale}/api/*.php")) ?: [];
        if ($files === []) {
            return self::$cache[$locale] = null;
        }

        $exact = [];
        $buckets = [];
        foreach ($files as $file) {
            $part = (static fn (string $path) => include $path)($file); // portée isolée : un dictionnaire ne peut pas écraser nos variables
            $exact += $part['exact'] ?? [];
            foreach ($part['patterns'] ?? [] as $fr => $en) {
                $prefix = preg_split('/\{\w+\}/', $fr, 2)[0];
                $regex = '/(?J)^'.preg_replace_callback(
                    '/\{(\w+)\}|((?:(?!\{\w+\}).)+)/su',
                    fn ($m) => ($m[1] ?? '') !== '' ? '(?<'.$m[1].'>.+?)' : preg_quote($m[2], '/'),
                    $fr
                ).'$/su';
                $buckets[mb_strlen($prefix) >= 3 ? self::bucketKey($prefix) : ''][] = [$regex, $en];
            }
        }

        return self::$cache[$locale] = ['exact' => $exact, 'buckets' => $buckets];
    }

    /** Réinitialise le cache (tests). */
    public static function flush(): void
    {
        self::$cache = [];
    }
}
