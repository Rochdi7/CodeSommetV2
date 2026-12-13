<?php

namespace App\Support;

/**
 * Correspondance URL publique <-> chemin interne pour les versions FR / EN.
 *
 * - Chemin interne : celui des routes Laravel (/about, /services/…, /tools/…).
 * - FR (défaut) : slug français à la racine (config/localization.php → fr_paths).
 * - EN : préfixe /en + chemin interne (slugs anglais).
 *
 * Seules les « pages » publiques sont localisées. Tout autre chemin (admin,
 * API, assets, POST techniques, sitemap…) traverse sans modification.
 */
class Localizer
{
    /** @var array<string,string>|null interne => FR */
    private static ?array $frPaths = null;

    /** @var array<string,string>|null FR => interne */
    private static ?array $frReverse = null;

    /** Pages dont le chemin FR = chemin interne, et qui existent en EN. */
    private const SAME_PATH_PAGES = ['/', '/contact', '/blog'];

    public static function locales(): array
    {
        return array_keys(config('localization.locales', ['fr' => []]));
    }

    public static function defaultLocale(): string
    {
        return config('localization.default', 'fr');
    }

    public static function current(): string
    {
        $locale = app()->getLocale();

        return in_array($locale, self::locales(), true) ? $locale : self::defaultLocale();
    }

    public static function prefix(string $locale): string
    {
        return (string) config("localization.locales.{$locale}.prefix", '');
    }

    private static function frPaths(): array
    {
        if (self::$frPaths === null) {
            self::$frPaths = config('localization.fr_paths', []);
            self::$frReverse = array_flip(self::$frPaths);
        }

        return self::$frPaths;
    }

    private static function frReverse(): array
    {
        self::frPaths();

        return self::$frReverse;
    }

    public static function normalize(string $path): string
    {
        $path = '/'.ltrim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }

    /** Chemin interne d'une page publique localisable (existe en FR et, sauf exception, en EN). */
    public static function isPage(string $internal): bool
    {
        $internal = self::normalize($internal);

        if (in_array($internal, self::SAME_PATH_PAGES, true) || isset(self::frPaths()[$internal])) {
            return true;
        }

        foreach (config('localization.fr_prefixes', []) as $from => $to) {
            if (str_starts_with($internal, $from) && strlen($internal) > strlen($from)) {
                return true;
            }
        }

        return self::isFrOnly($internal) || self::isFrContent($internal) || self::isEnOnly($internal);
    }

    /** Landing page qui n'existe qu'en anglais (config/pages.php : en_only_services + en_draft_services). */
    public static function isEnOnly(string $internal): bool
    {
        $internal = self::normalize($internal);

        foreach (array_merge(config('pages.en_only_services', []), config('pages.en_draft_services', [])) as $slug) {
            if ($internal === '/services/'.$slug) {
                return true;
            }
        }

        return false;
    }

    /** Article de blog : URL /en disponible, mais contenu unique rédigé dans l'admin. */
    public static function isFrContent(string $internal): bool
    {
        $internal = self::normalize($internal);

        foreach (config('localization.fr_content_prefixes', []) as $prefix) {
            if (str_starts_with($internal, $prefix) && strlen($internal) > strlen($prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Version traduite (hors langue par défaut) servie aux visiteurs mais non
     * indexée : config/localization.php « noindex_translations ».
     */
    public static function isNoindexTranslation(string $internal, ?string $locale = null): bool
    {
        $locale ??= app()->getLocale();

        return $locale !== self::defaultLocale()
            && in_array(self::normalize($internal), config('localization.noindex_translations', []), true);
    }

    /** Page qui n'existe qu'en français (blog : contenu en base rédigé en FR). */
    public static function isFrOnly(string $internal): bool
    {
        $internal = self::normalize($internal);

        foreach (config('localization.fr_only_prefixes', []) as $prefix) {
            if ($internal === $prefix || str_starts_with($internal, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    public static function hasLocale(string $internal, string $locale): bool
    {
        if (! self::isPage($internal)) {
            return false;
        }

        if (self::isEnOnly($internal)) {
            return $locale === 'en';
        }

        return $locale === self::defaultLocale() || ! self::isFrOnly($internal);
    }

    /** Chemin interne => chemin public FR. */
    public static function toFr(string $internal): string
    {
        $internal = self::normalize($internal);
        $map = self::frPaths();

        if (isset($map[$internal])) {
            return $map[$internal];
        }

        foreach (config('localization.fr_prefixes', []) as $from => $to) {
            if (str_starts_with($internal, $from)) {
                return $to.substr($internal, strlen($from));
            }
        }

        return $internal;
    }

    /** Chemin public FR => chemin interne (null si ce n'est pas un slug FR traduit). */
    public static function fromFr(string $public): ?string
    {
        $public = self::normalize($public);
        $reverse = self::frReverse();

        if (isset($reverse[$public])) {
            return $reverse[$public];
        }

        foreach (config('localization.fr_prefixes', []) as $from => $to) {
            if (str_starts_with($public, $to) && strlen($public) > strlen($to)) {
                return $from.substr($public, strlen($to));
            }
        }

        return null;
    }

    /** Chemin interne => chemin public dans la langue donnée (inchangé si ce n'est pas une page). */
    public static function localizePath(string $internal, ?string $locale = null): string
    {
        $locale ??= self::current();
        $normalized = self::normalize($internal);

        if (! self::isPage($normalized)) {
            return $internal;
        }

        if ($locale === self::defaultLocale() || self::isFrOnly($normalized)) {
            return self::toFr($normalized);
        }

        $prefix = self::prefix($locale);

        return $normalized === '/' ? $prefix : $prefix.$normalized;
    }

    /**
     * Localise une URL (relative « /chemin?x#y » ou absolue sur l'hôte du site).
     * Idempotent : une URL déjà publique (slug FR, /en/…) n'est pas une page
     * interne et ressort inchangée. Les URL externes ne sont jamais touchées.
     */
    public static function localizeUrl(string $url, ?string $locale = null): string
    {
        if ($url === '' || str_starts_with($url, '//') || str_starts_with($url, '#')) {
            return $url;
        }

        $root = '';
        $rest = $url;

        if (preg_match('#^(https?://[^/?\#]+)(.*)$#i', $url, $m)) {
            if (! self::isOwnHost($m[1])) {
                return $url;
            }
            $root = $m[1];
            $rest = $m[2] === '' ? '/' : $m[2];
        } elseif (! str_starts_with($url, '/')) {
            return $url;
        }

        $suffix = '';
        if (preg_match('/^([^?#]*)([?#].*)$/s', $rest, $m)) {
            [$rest, $suffix] = [$m[1], $m[2]];
        }

        $path = $rest === '' ? '/' : $rest;
        $localized = self::localizePath($path, $locale);

        if ($localized === $path) {
            return $url;
        }

        // Accueil absolu FR : « https://site » (sans « / ») comme le fait route('home').
        if ($root !== '' && $localized === '/') {
            $localized = $rest === '' ? '' : '/';
        }

        // Accueil relatif + ancre/requête : « /#x » → « /en#x » reste valide.
        return $root.$localized.$suffix;
    }

    private static function isOwnHost(string $root): bool
    {
        $host = strtolower((string) parse_url($root, PHP_URL_HOST));
        $hosts = [strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST))];

        if (app()->bound('request')) {
            $hosts[] = strtolower((string) request()->getHost());
        }

        return $host !== '' && in_array($host, array_filter($hosts), true);
    }

    /** Chemin interne de la requête courante (après réécriture par LocalizeRequest). */
    public static function currentInternalPath(): string
    {
        return self::normalize(request()->getPathInfo());
    }

    public static function absolute(string $publicPath): string
    {
        $base = rtrim((string) config('app.url'), '/');

        return $publicPath === '/' ? $base : $base.$publicPath;
    }

    /**
     * Versions linguistiques fixées par le contrôleur pour la requête courante
     * (articles de blog : chaque traduction a son propre slug).
     *
     * @param  array<string, string>  $alternates  locale => chemin public
     */
    public static function setPageVersions(string $canonicalPath, array $alternates): void
    {
        request()->attributes->set('cs_page_versions', [
            'canonical' => $canonicalPath,
            'alternates' => $alternates,
        ]);
    }

    /** @return array{canonical: string, alternates: array<string, string>}|null */
    private static function pageVersions(): ?array
    {
        return app()->bound('request') ? request()->attributes->get('cs_page_versions') : null;
    }

    /** URL canonique absolue de la page courante dans la langue courante. */
    public static function canonical(): string
    {
        if ($versions = self::pageVersions()) {
            return self::absolute($versions['canonical']);
        }

        $internal = self::currentInternalPath();
        $locale = self::isFrContent($internal) ? self::defaultLocale() : null;
        $path = self::isPage($internal) ? self::localizePath($internal, $locale) : $internal;

        return self::absolute($path === '/' ? '/' : $path);
    }

    /**
     * Versions linguistiques de la page courante : [locale => URL absolue].
     * Vide si la page n'est pas localisable.
     */
    public static function alternates(?string $internal = null): array
    {
        if ($internal === null && ($versions = self::pageVersions())) {
            return array_map(fn (string $path) => self::absolute($path), $versions['alternates']);
        }

        $internal = self::normalize($internal ?? self::currentInternalPath());

        if (! self::isPage($internal)) {
            return [];
        }

        $out = [];
        foreach (self::locales() as $locale) {
            if (self::hasLocale($internal, $locale)
                && ($locale === self::defaultLocale() || ! self::isFrContent($internal))
                && ! self::isNoindexTranslation($internal, $locale)) {
                $out[$locale] = self::absolute(self::localizePath($internal, $locale));
            }
        }

        return $out;
    }

    /** Lien du sélecteur de langue : même page dans l'autre langue, sinon son accueil. */
    public static function switchUrl(string $locale): string
    {
        if ($versions = self::pageVersions()) {
            // Article sans traduction dans cette langue : index du blog de la langue.
            return $versions['alternates'][$locale] ?? self::localizePath('/blog', $locale);
        }

        $internal = self::currentInternalPath();
        $target = self::hasLocale($internal, $locale) ? $internal : '/';

        return self::localizePath($target, $locale);
    }
}
