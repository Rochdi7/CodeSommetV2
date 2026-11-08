<?php

namespace App\Services\Audit;

/**
 * Erreurs et avertissements que la console du navigateur affichera
 * (Chrome DevTools), déduits sans navigateur :
 *
 *   certain  — ressource en 404/410/5xx, contenu mixte bloqué, refus CSP :
 *              le navigateur les affiche à chaque chargement ;
 *   probable — dépréciations et avertissements déclenchés par un code
 *              présent dans la page.
 *
 * Lorsque le rendu navigateur (Playwright) a tourné, ses vraies erreurs
 * console s'ajoutent à la liste (source « browser »).
 */
final class ConsolePredictor
{
    private const LOADED_TYPES = ['script', 'style', 'image', 'font', 'icon', 'manifest', 'media'];

    private const TYPE_LABEL = [
        'script' => 'script', 'style' => 'stylesheet', 'image' => 'image', 'font' => 'font',
        'icon' => 'image', 'manifest' => 'manifest', 'media' => 'video', 'iframe' => 'frame',
    ];

    /**
     * @param  array<string, mixed>  $inv  ResourceInventory::collect()
     * @param  list<array<string, mixed>>  $resources  ressources + statut sondé
     * @param  array<string, string>  $headers  en-têtes de la page
     * @param  array<string, mixed>|null  $favicon  sonde /favicon.ico (si aucune icône déclarée)
     * @param  list<string>  $renderedErrors  erreurs console réelles (rendu navigateur)
     * @return list<array<string, mixed>>
     */
    public static function predict(string $pageUrl, array $inv, array $resources, array $headers, ?array $favicon, array $renderedErrors = []): array
    {
        $out = [];
        $https = str_starts_with(strtolower($pageUrl), 'https://');

        // ── 1. Ressources introuvables ───────────────────────────────────
        foreach ($resources as $r) {
            if (! in_array($r['type'], self::LOADED_TYPES, true)) {
                continue;
            }
            $status = (int) ($r['status'] ?? 0);
            if ($status === 404 || $status === 410 || ($status >= 500 && $status <= 599)) {
                $out[] = self::item('error', 'network', 'certain',
                    "Failed to load resource: the server responded with a status of {$status} (" . self::reason($status) . ')',
                    'Fichier introuvable (' . self::TYPE_LABEL[$r['type']] . ') : le navigateur le demande à chaque visite et échoue.',
                    $r['url']);
            }
        }
        if ($favicon !== null && in_array((int) ($favicon['status'] ?? 0), [404, 410], true)) {
            $out[] = self::item('error', 'network', 'certain',
                'GET ' . $favicon['url'] . ' ' . $favicon['status'] . ' (Not Found)',
                'Aucune icône déclarée et /favicon.ico est absent : le navigateur le réclame quand même et obtient une erreur 404.',
                $favicon['url']);
        }

        // ── 2. Contenu mixte ─────────────────────────────────────────────
        if ($https) {
            foreach ($resources as $r) {
                if (! ($r['insecure'] ?? false)) {
                    continue;
                }
                $active = in_array($r['type'], ['script', 'style', 'iframe', 'font', 'manifest'], true);
                $kind = self::TYPE_LABEL[$r['type']] ?? 'resource';
                $out[] = $active
                    ? self::item('error', 'mixed', 'certain',
                        "Mixed Content: The page at '{$pageUrl}' was loaded over HTTPS, but requested an insecure {$kind} '{$r['url']}'. This request has been blocked; the content must be served over HTTPS.",
                        'Fichier appelé en http:// sur une page https:// : le navigateur le bloque, la fonctionnalité concernée ne marche pas.',
                        $r['url'])
                    : self::item('warning', 'mixed', 'certain',
                        "Mixed Content: The page at '{$pageUrl}' was loaded over HTTPS, but requested an insecure element '{$r['url']}'. This request was automatically upgraded to HTTPS.",
                        'Image appelée en http:// : le navigateur tente le https, et le cadenas peut afficher un avertissement.',
                        $r['url']);
            }
        }

        // ── 3. Content-Security-Policy ───────────────────────────────────
        foreach ([['content-security-policy', false], ['content-security-policy-report-only', true]] as [$name, $reportOnly]) {
            $header = (string) ($headers[$name] ?? '');
            if ($name === 'content-security-policy' && ($inv['cspMeta'] ?? null)) {
                $header = trim($header . ($header !== '' ? ', ' : '') . $inv['cspMeta']);
            }
            if ($header === '') {
                continue;
            }
            $csp = new CspPolicy($header, $pageUrl);
            foreach (self::cspViolations($csp, $inv, $resources) as [$msg, $url]) {
                $prefix = $reportOnly ? '[Report Only] ' : '';
                $out[] = self::item($reportOnly ? 'warning' : 'error', 'csp', 'certain', $prefix . $msg,
                    $reportOnly
                        ? 'Votre politique de sécurité (mode rapport) signale ce chargement : il serait bloqué si elle était appliquée.'
                        : 'Votre propre politique de sécurité (CSP) bloque ce chargement : le script, le style ou le service concerné ne fonctionne pas.',
                    $url);
            }
        }

        // ── 4. Préchargements mal déclarés ───────────────────────────────
        foreach ($inv['preloads'] ?? [] as $p) {
            $url = UrlResolver::resolve((string) $p['href'], $pageUrl) ?? (string) $p['href'];
            if (! $p['module'] && ($p['as'] ?? '') === '') {
                $out[] = self::item('warning', 'preload', 'certain',
                    "<link rel=preload> must have a valid `as` value",
                    'Préchargement sans attribut as : le navigateur ignore la consigne et télécharge le fichier deux fois.',
                    $url);
            } elseif (($p['as'] ?? '') === 'font' && ! $p['crossorigin']) {
                $out[] = self::item('warning', 'preload', 'certain',
                    "A preload for '{$url}' is found, but is not used because the request credentials mode does not match. Consider taking a look at crossorigin attribute.",
                    'Police préchargée sans crossorigin : le préchargement est perdu et la police est téléchargée deux fois.',
                    $url);
            }
        }

        // ── 5. Dépréciations et violations JavaScript ────────────────────
        $inline = $inv['inline'] ?? [];
        if ($inline['syncXhr'] ?? false) {
            $out[] = self::item('warning', 'deprecation', 'probable',
                "[Deprecation] Synchronous XMLHttpRequest on the main thread is deprecated because of its detrimental effects to the end user's experience.",
                'Un script fait une requête synchrone : la page se fige le temps de la réponse.', null);
        }
        if ($inline['unload'] ?? false) {
            $out[] = self::item('warning', 'deprecation', 'probable',
                '[Deprecation] Unload event listeners are deprecated and will be removed.',
                'Un script utilise l\'événement unload, en cours de suppression dans Chrome : son code cessera de s\'exécuter.', null);
        }
        if ($inline['documentWrite'] ?? false) {
            $out[] = self::item('warning', 'violation', 'probable',
                '[Violation] Avoid using document.write().',
                'document.write() bloque l\'affichage ; Chrome peut même ignorer le script sur connexion lente.', null);
        }
        if (($inv['forms']['passwordNoAutocomplete'] ?? 0) > 0) {
            $out[] = self::item('info', 'dom', 'certain',
                '[DOM] Input elements should have autocomplete attributes (suggested: "current-password")',
                'Champ mot de passe sans attribut autocomplete : les gestionnaires de mots de passe fonctionnent mal.', null);
        }

        // ── 6. Vraies erreurs relevées par le navigateur ─────────────────
        foreach (array_slice($renderedErrors, 0, 10) as $msg) {
            $out[] = self::item('error', 'browser', 'certain', (string) $msg, 'Erreur relevée en exécutant la page dans un vrai navigateur.', null);
        }

        // Dédoublonnage (même message + même URL).
        $unique = [];
        foreach ($out as $o) {
            $unique[md5($o['level'] . $o['message'] . ($o['url'] ?? ''))] = $o;
        }

        $order = ['error' => 0, 'warning' => 1, 'info' => 2];
        $list = array_values($unique);
        usort($list, fn ($a, $b) => $order[$a['level']] <=> $order[$b['level']]);

        return array_slice($list, 0, 40);
    }

    /**
     * @return list<array{0: string, 1: string|null}>
     */
    private static function cspViolations(CspPolicy $csp, array $inv, array $resources): array
    {
        $chains = [
            'script' => [['script-src-elem', 'script-src', 'default-src'], 'script', 'Refused to load the script'],
            'style' => [['style-src-elem', 'style-src', 'default-src'], 'stylesheet', 'Refused to load the stylesheet'],
            'image' => [['img-src', 'default-src'], 'image', 'Refused to load the image'],
            'icon' => [['img-src', 'default-src'], 'image', 'Refused to load the image'],
            'font' => [['font-src', 'default-src'], 'font', 'Refused to load the font'],
            'iframe' => [['frame-src', 'child-src', 'default-src'], 'frame', 'Refused to frame'],
            'manifest' => [['manifest-src', 'default-src'], 'manifest', 'Refused to load manifest'],
            'media' => [['media-src', 'default-src'], 'media', 'Refused to load media'],
        ];

        $out = [];
        foreach ($resources as $r) {
            if (! isset($chains[$r['type']])) {
                continue;
            }
            [$chain, , $verb] = $chains[$r['type']];
            $blocked = $csp->blocksUrl($chain, $r['url'], (bool) ($r['nonce'] ?? false), $r['type'] === 'script');
            if ($blocked !== null) {
                $out[] = ["{$verb} '{$r['url']}' because it violates the following Content Security Policy directive: \"{$blocked}\".", $r['url']];
            }
        }

        $inline = $inv['inline'] ?? [];
        $blockedScripts = 0;
        $directive = null;
        foreach ($inline['scriptList'] ?? [] as $s) {
            $d = $csp->blocksInline(['script-src-elem', 'script-src', 'default-src'], (bool) $s['nonce'], $s['sha256']);
            if ($d !== null) {
                $blockedScripts++;
                $directive = $d;
            }
        }
        if ($blockedScripts > 0) {
            $out[] = ["Refused to execute inline script because it violates the following Content Security Policy directive: \"{$directive}\". Either the 'unsafe-inline' keyword, a hash, or a nonce is required to enable inline execution." . ($blockedScripts > 1 ? " (×{$blockedScripts})" : ''), null];
        }

        if (($inline['eventHandlers'] ?? 0) > 0 && ($d = $csp->blocksInline(['script-src-attr', 'script-src', 'default-src'], false, null, true)) !== null) {
            $out[] = ["Refused to execute inline event handler because it violates the following Content Security Policy directive: \"{$d}\". (×{$inline['eventHandlers']})", null];
        }
        if (($inline['styleBlocks'] ?? 0) > 0 && ($d = $csp->blocksInline(['style-src-elem', 'style-src', 'default-src'])) !== null) {
            $out[] = ["Refused to apply inline style because it violates the following Content Security Policy directive: \"{$d}\". (<style> ×{$inline['styleBlocks']})", null];
        }
        if (($inline['styleAttributes'] ?? 0) > 0 && ($d = $csp->blocksInline(['style-src-attr', 'style-src', 'default-src'], false, null, true)) !== null) {
            $out[] = ["Refused to apply inline style because it violates the following Content Security Policy directive: \"{$d}\". (style=\"\" ×{$inline['styleAttributes']})", null];
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    private static function item(string $level, string $source, string $certainty, string $message, string $explain, ?string $url): array
    {
        return [
            'level' => $level,
            'source' => $source,
            'certainty' => $certainty,
            'message' => mb_substr($message, 0, 600),
            'explain' => $explain,
            'url' => $url !== null ? mb_substr($url, 0, 500) : null,
        ];
    }

    private static function reason(int $status): string
    {
        return match ($status) {
            404 => 'Not Found',
            410 => 'Gone',
            500 => 'Internal Server Error',
            502 => 'Bad Gateway',
            503 => 'Service Unavailable',
            504 => 'Gateway Timeout',
            default => '',
        };
    }
}
