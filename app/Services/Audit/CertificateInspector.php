<?php

namespace App\Services\Audit;

/**
 * Lecture du certificat TLS présenté par le serveur (expiration, émetteur).
 * Connexion épinglée sur l'IP déjà validée par SafeUrlValidator, avec le
 * vrai nom d'hôte en SNI. Classe distincte pour pouvoir être remplacée dans
 * les tests (aucune connexion réelle).
 */
class CertificateInspector
{
    /**
     * @param  list<string>  $ips  IP validées (SSRF)
     * @return array{daysLeft: int, validTo: string, issuer: string, matchesHost: bool}|null
     */
    public function inspect(string $host, array $ips, int $timeout = 5): ?array
    {
        $target = $ips[0] ?? null;
        if ($target === null || ! function_exists('stream_socket_client') || ! function_exists('openssl_x509_parse')) {
            return null;
        }
        if (str_contains($target, ':')) {
            $target = '[' . $target . ']';
        }

        $context = stream_context_create(['ssl' => [
            'capture_peer_cert' => true,
            'verify_peer' => false,
            'verify_peer_name' => false,
            'peer_name' => $host,
            'SNI_enabled' => true,
        ]]);

        $client = @stream_socket_client("ssl://{$target}:443", $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
        if (! $client) {
            return null;
        }
        $params = stream_context_get_params($client);
        fclose($client);

        $cert = @openssl_x509_parse($params['options']['ssl']['peer_certificate'] ?? '');
        if (! is_array($cert) || ! isset($cert['validTo_time_t'])) {
            return null;
        }

        $names = [];
        if (isset($cert['subject']['CN'])) {
            $names[] = strtolower((string) $cert['subject']['CN']);
        }
        foreach (explode(',', (string) ($cert['extensions']['subjectAltName'] ?? '')) as $san) {
            $san = trim($san);
            if (str_starts_with($san, 'DNS:')) {
                $names[] = strtolower(substr($san, 4));
            }
        }
        $host = strtolower($host);
        $matches = false;
        foreach ($names as $n) {
            if ($n === $host || (str_starts_with($n, '*.') && str_ends_with($host, substr($n, 1)) && substr_count($host, '.') === substr_count($n, '.'))) {
                $matches = true;
                break;
            }
        }

        return [
            'daysLeft' => (int) floor(($cert['validTo_time_t'] - time()) / 86400),
            'validTo' => gmdate('Y-m-d', (int) $cert['validTo_time_t']),
            'issuer' => (string) ($cert['issuer']['O'] ?? $cert['issuer']['CN'] ?? ''),
            'matchesHost' => $matches,
        ];
    }
}
