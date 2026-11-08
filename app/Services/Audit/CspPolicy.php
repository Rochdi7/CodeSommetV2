<?php

namespace App\Services\Audit;

/**
 * Évaluateur Content-Security-Policy (niveau 3, sous-ensemble utile) :
 * dit si le navigateur autoriserait une ressource, un script inline ou un
 * attribut de style — exactement ce que Chrome refuse en console avec
 * « Refused to load … because it violates the following Content Security
 * Policy directive ».
 */
final class CspPolicy
{
    /** @var list<array<string, list<string>>> une entrée par politique */
    private array $policies = [];

    public function __construct(string $header, private string $pageUrl)
    {
        // Plusieurs en-têtes CSP sont concaténés par des virgules : chaque
        // politique s'applique (la plus stricte gagne).
        foreach (explode(',', $header) as $policy) {
            $directives = [];
            foreach (explode(';', $policy) as $part) {
                $tokens = preg_split('/\s+/', trim($part)) ?: [];
                $name = strtolower((string) array_shift($tokens));
                if ($name === '' || isset($directives[$name])) {
                    continue; // directive dupliquée : la première gagne
                }
                $directives[$name] = array_values(array_filter($tokens, fn ($t) => $t !== ''));
            }
            if ($directives !== []) {
                $this->policies[] = $directives;
            }
        }
    }

    public function isEmpty(): bool
    {
        return $this->policies === [];
    }

    public function has(string $directive): bool
    {
        foreach ($this->policies as $p) {
            if (isset($p[$directive])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Directive qui bloquerait l'URL, ou null si autorisée.
     *
     * @param  list<string>  $chain  ex. ['script-src-elem', 'script-src', 'default-src']
     */
    public function blocksUrl(array $chain, string $url, bool $hasNonce = false, bool $isScript = false): ?string
    {
        foreach ($this->policies as $p) {
            [$name, $sources] = $this->effective($p, $chain);
            if ($name === null) {
                continue;
            }
            if ($isScript && in_array("'strict-dynamic'", $sources, true)) {
                // strict-dynamic : la liste d'hôtes est ignorée, seul un
                // nonce (ou un hash) autorise un <script src> du HTML.
                if ($hasNonce && $this->hasPrefix($sources, "'nonce-")) {
                    continue;
                }

                return $name . ' ' . implode(' ', $sources);
            }
            if ($hasNonce && $this->hasPrefix($sources, "'nonce-")) {
                continue;
            }
            if (! $this->matchesAny($sources, $url)) {
                return $name . ' ' . implode(' ', $sources);
            }
        }

        return null;
    }

    /**
     * Directive qui bloquerait un code inline (script, <style>, attribut).
     *
     * @param  list<string>  $chain
     */
    public function blocksInline(array $chain, bool $hasNonce = false, ?string $sha256 = null, bool $isAttribute = false): ?string
    {
        foreach ($this->policies as $p) {
            [$name, $sources] = $this->effective($p, $chain);
            if ($name === null) {
                continue;
            }
            $hasNonceOrHash = $this->hasPrefix($sources, "'nonce-") || $this->hasPrefix($sources, "'sha");
            if (! $isAttribute && $hasNonce && $this->hasPrefix($sources, "'nonce-")) {
                continue;
            }
            if ($sha256 !== null && in_array("'sha256-{$sha256}'", $sources, true) && (! $isAttribute || in_array("'unsafe-hashes'", $sources, true))) {
                continue;
            }
            // 'unsafe-inline' est ignoré dès qu'un nonce ou un hash figure
            // dans la directive (CSP niveau 2+).
            if (in_array("'unsafe-inline'", $sources, true) && ! $hasNonceOrHash) {
                continue;
            }

            return $name . ' ' . implode(' ', $sources);
        }

        return null;
    }

    /**
     * @param  array<string, list<string>>  $policy
     * @param  list<string>  $chain
     * @return array{0: string|null, 1: list<string>}
     */
    private function effective(array $policy, array $chain): array
    {
        foreach ($chain as $d) {
            if (isset($policy[$d])) {
                return [$d, $policy[$d]];
            }
        }

        return [null, []];
    }

    /**
     * @param  list<string>  $sources
     */
    private function hasPrefix(array $sources, string $prefix): bool
    {
        foreach ($sources as $s) {
            if (str_starts_with(strtolower($s), $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $sources
     */
    private function matchesAny(array $sources, string $url): bool
    {
        $u = parse_url($url);
        $scheme = strtolower($u['scheme'] ?? '');
        $host = strtolower($u['host'] ?? '');
        $port = $u['port'] ?? ($scheme === 'https' ? 443 : ($scheme === 'http' ? 80 : null));
        $path = $u['path'] ?? '/';

        $page = parse_url($this->pageUrl);
        $pScheme = strtolower($page['scheme'] ?? 'https');
        $pHost = strtolower($page['host'] ?? '');
        $pPort = $page['port'] ?? ($pScheme === 'https' ? 443 : 80);

        foreach ($sources as $src) {
            $s = strtolower($src);
            if ($s === "'none'") {
                continue;
            }
            if ($s === '*') {
                if (in_array($scheme, ['http', 'https', 'ws', 'wss'], true) || $scheme === $pScheme) {
                    return true;
                }

                continue;
            }
            if ($s === "'self'") {
                $schemeOk = $scheme === $pScheme || ($pScheme === 'http' && $scheme === 'https');
                $portOk = $port === $pPort || ($pScheme === 'http' && $scheme === 'https' && $port === 443);
                if ($schemeOk && $host === $pHost && $portOk) {
                    return true;
                }

                continue;
            }
            if (str_starts_with($s, "'")) {
                continue; // mots-clés, nonces, hashes
            }
            if (preg_match('#^([a-z][a-z0-9+.-]*):$#', $s, $m)) {
                if ($scheme === $m[1] || ($m[1] === 'http' && $scheme === 'https') || ($m[1] === 'ws' && $scheme === 'wss')) {
                    return true;
                }

                continue;
            }
            if (! preg_match('#^(?:([a-z][a-z0-9+.-]*)://)?(\*|\*\.[^/:]+|[^/:]+)(?::(\d+|\*))?(/.*)?$#', $s, $m)) {
                continue;
            }
            $sScheme = $m[1] ?? '';
            $sHost = $m[2];
            $sPort = $m[3] ?? '';
            $sPath = $m[4] ?? '';

            if ($sScheme !== '') {
                if (! ($scheme === $sScheme || ($sScheme === 'http' && $scheme === 'https') || ($sScheme === 'ws' && $scheme === 'wss'))) {
                    continue;
                }
            } elseif (! ($scheme === $pScheme || ($pScheme === 'http' && $scheme === 'https'))) {
                continue;
            }

            if ($sHost === '*') {
                // hôte joker seul : tout hôte
            } elseif (str_starts_with($sHost, '*.')) {
                if (! str_ends_with($host, substr($sHost, 1))) {
                    continue;
                }
            } elseif ($host !== $sHost) {
                continue;
            }

            if ($sPort === '*') {
                // tout port
            } elseif ($sPort !== '') {
                if ((int) $sPort !== $port) {
                    continue;
                }
            } else {
                $default = ($sScheme ?: $scheme) === 'http' ? 80 : 443;
                if ($port !== $default && ! ($scheme === 'https' && $port === 443)) {
                    continue;
                }
            }

            if ($sPath !== '' && $sPath !== '/') {
                if (str_ends_with($sPath, '/')) {
                    if (! str_starts_with($path, $sPath)) {
                        continue;
                    }
                } elseif (rawurldecode($path) !== rawurldecode($sPath)) {
                    continue;
                }
            }

            return true;
        }

        return false;
    }
}
