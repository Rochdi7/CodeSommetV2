<?php

namespace App\Services\Tools;

use App\Services\Audit\CertificateInspector;
use App\Services\SafeHttpFetcher;
use App\Services\SafeUrlValidator;

/**
 * Score de fondations SEO techniques (/tools/domain-authority-checker).
 *
 * Applique les 6 contrôles et le barème publiés dans la FAQ de la page :
 * accessibilité 30, HTTPS 25, certificat SSL 20, sitemap 10, robots.txt 10,
 * redirection WWW 5. Aucune API tierce ni clé : tout est mesuré en direct.
 * Ce score ne mesure aucun backlink et n'est pas une autorité de domaine.
 */
class SeoFoundationsTool
{
    public const SCORING = "Barème sur 100 : accessibilité 30, HTTPS 25, certificat SSL 20, sitemap 10, robots.txt 10, redirection WWW 5. Ce score ne mesure pas les backlinks.";

    public function __construct(
        private SafeHttpFetcher $fetcher,
        private SafeUrlValidator $validator,
        private CertificateInspector $certificates,
    ) {
    }

    /**
     * @param  string  $host  Hôte public déjà validé (SSRF)
     * @return array{score: int, checks: list<array<string, mixed>>, certificate: array<string, mixed>|null}
     */
    public function run(string $host): array
    {
        $host = strtolower($host);
        $isIp = filter_var($host, FILTER_VALIDATE_IP) !== false;
        $alt = str_starts_with($host, 'www.') ? substr($host, 4) : 'www.' . $host;

        $httpsUrl = "https://{$host}/";
        $httpUrl = "http://{$host}/";
        $altUrl = "https://{$alt}/";

        $probes = $this->fetcher->probe($isIp ? [$httpsUrl, $httpUrl] : [$httpsUrl, $httpUrl, $altUrl], 8, 14.0);
        $https = $probes[$httpsUrl];
        $http = $probes[$httpUrl];

        // Une réponse HTTPS passe par cURL, qui vérifie la chaîne, le nom et
        // les dates : elle prouve que le certificat est valide.
        $httpsOk = $https['status'] > 0;
        $certificate = $this->certificates->inspect($host, $this->validator->validate($httpsUrl)['ips'] ?? [], 10);
        $tlsUp = $httpsOk || $certificate !== null;

        $checks = [
            $this->accessibility($https, $http, $tlsUp),
            $this->https($tlsUp, $https['error'], $http),
            $this->certificate($httpsOk, $https['error'], $certificate),
        ];

        // HTTPS en échec et HTTP qui redirige : aucun fichier n'est lisible,
        // inutile d'attendre des requêtes vouées à échouer.
        $base = $httpsOk ? "https://{$host}" : ($http['status'] >= 200 && $http['status'] < 300 ? "http://{$host}" : null);
        $robots = $base !== null ? $this->body($base . '/robots.txt') : null;
        // Une page d'erreur HTML servie en 200 n'est pas un robots.txt.
        if ($robots !== null && (trim($robots) === '' || preg_match('/<(?:!doctype|html|body)\b/i', $robots))) {
            $robots = null;
        }

        $checks[] = $this->sitemap($base, $robots);
        $checks[] = $robots !== null
            ? $this->check('Robots.txt', 'pass', 'robots.txt trouvé', 10, 10)
            : $this->check('Robots.txt', 'warning', $base === null ? 'robots.txt inaccessible : le site ne se charge pas correctement' : 'Aucun robots.txt valide trouvé', 0, 10);
        $checks[] = $this->www($host, $alt, $https, $isIp ? null : $probes[$altUrl], $httpsOk || $http['status'] > 0);

        return [
            'score' => (int) array_sum(array_column($checks, 'points')),
            'checks' => $checks,
            'certificate' => $certificate,
        ];
    }

    /** @return array<string, mixed> */
    private function accessibility(array $https, array $http, bool $tlsUp): array
    {
        $name = 'Accessibilité du domaine';
        $status = $https['status'] ?: $http['status'];

        if ($status === 0) {
            return $tlsUp
                ? $this->check($name, 'warning', 'Le serveur est joignable mais ne renvoie aucune page exploitable', 15, 30)
                : $this->check($name, 'fail', 'Le domaine ne répond pas', 0, 30);
        }
        if ($status >= 500) {
            return $this->check($name, 'fail', "Le serveur répond par une erreur (HTTP {$status})", 0, 30);
        }
        // 401/403/429 : protection anti-robots, le site est bien en ligne.
        if (in_array($status, [401, 403, 429], true)) {
            return $this->check($name, 'pass', "Le domaine répond, mais refuse notre robot (HTTP {$status})", 30, 30);
        }
        if ($status >= 400) {
            return $this->check($name, 'warning', "La page d'accueil renvoie une erreur (HTTP {$status})", 15, 30);
        }

        return $this->check($name, 'pass', "Le domaine répond (HTTP {$status})", 30, 30);
    }

    /** @return array<string, mixed> */
    private function https(bool $tlsUp, ?string $error, array $http): array
    {
        if (! $tlsUp && $error === 'timeout') {
            return $this->check('HTTPS', 'warning', "HTTPS n'a pas répondu à temps : relancez l'analyse", 0, 25);
        }
        if (! $tlsUp) {
            return $this->check('HTTPS', 'fail', "HTTPS n'est pas disponible sur ce domaine", 0, 25);
        }
        if ($http['status'] >= 200 && $http['status'] < 300) {
            return $this->check('HTTPS', 'warning', 'HTTPS est actif, mais la version HTTP reste accessible sans redirection', 15, 25);
        }
        if (str_starts_with(strtolower((string) $http['location']), 'https://')) {
            return $this->check('HTTPS', 'pass', 'HTTPS est actif et le HTTP y redirige', 25, 25);
        }

        return $this->check('HTTPS', 'pass', 'HTTPS est actif', 25, 25);
    }

    /** @return array<string, mixed> */
    private function certificate(bool $httpsOk, ?string $error, ?array $cert): array
    {
        $name = 'Certificat SSL';
        $fix = 'Renouvelez ou réinstallez le certificat chez votre hébergeur (Let\'s Encrypt est gratuit) et activez le renouvellement automatique.';

        if ($httpsOk) {
            if ($cert === null) {
                return $this->check($name, 'pass', 'Certificat SSL valide', 20, 20);
            }

            return $cert['daysLeft'] < 15
                ? $this->check($name, 'warning', "Le certificat SSL expire dans {$cert['daysLeft']} jours", 15, 20, $fix)
                : $this->check($name, 'pass', "Certificat SSL valide jusqu'au {$cert['validTo']}", 20, 20);
        }
        if ($cert === null && $error === 'timeout') {
            return $this->check($name, 'warning', "Certificat SSL non vérifiable : le serveur n'a pas répondu à temps", 0, 20);
        }
        if ($cert === null) {
            return $this->check($name, 'fail', 'Aucun certificat SSL détecté', 0, 20, $fix);
        }
        if ($cert['daysLeft'] < 0) {
            return $this->check($name, 'fail', "Le certificat SSL a expiré le {$cert['validTo']}", 0, 20, $fix);
        }
        if (! $cert['matchesHost']) {
            return $this->check($name, 'fail', 'Le certificat SSL ne correspond pas à ce domaine', 0, 20, $fix);
        }
        if ($error === 'timeout') {
            return $this->check($name, 'warning', "Certificat SSL présent, mais la page n'a pas répondu à temps pour le vérifier", 10, 20);
        }

        return $this->check($name, 'fail', 'Le certificat SSL n\'est pas reconnu (autosigné ou chaîne incomplète)', 0, 20, $fix);
    }

    /** @return array<string, mixed> */
    private function sitemap(?string $base, ?string $robots): array
    {
        if ($base !== null) {
            if ($this->isSitemap($this->body($base . '/sitemap.xml'))) {
                return $this->check('Sitemap', 'pass', 'sitemap.xml trouvé', 10, 10);
            }
            // Beaucoup de CMS utilisent un autre nom, déclaré dans robots.txt.
            if ($robots !== null && preg_match('/^\s*sitemap\s*:\s*(https?:\/\/\S+)/im', $robots, $m)) {
                // Un sitemap compressé (.gz) ne se lit pas en texte : sa
                // présence en 200 suffit.
                $body = $this->body($m[1]);
                if ($this->isSitemap($body) || ($body !== null && str_ends_with(strtolower($m[1]), '.gz'))) {
                    return $this->check('Sitemap', 'pass', 'Sitemap trouvé via robots.txt', 10, 10);
                }
            }
        }

        return $this->check('Sitemap', 'warning', $base === null ? 'Sitemap inaccessible : le site ne se charge pas correctement' : 'Aucun sitemap XML trouvé', 0, 10);
    }

    /** @return array<string, mixed> */
    private function www(string $host, string $alt, array $primary, ?array $other, bool $up): array
    {
        $name = 'Redirection WWW';
        $fix = 'Choisissez une seule version (avec ou sans www) et redirigez l\'autre vers elle en 301.';

        if (! $up) {
            return $this->check($name, 'warning', 'Redirection WWW non vérifiable : le domaine ne répond pas', 0, 5);
        }
        // `blocked` : l'autre version n'existe pas en DNS, donc aucun doublon.
        if ($other === null || $other['error'] === 'blocked') {
            return $this->check($name, 'pass', 'Une seule version du domaine existe (avec ou sans www)', 5, 5);
        }
        if ($this->leavesHost($primary, $host) || $this->leavesHost($other, $alt)) {
            return $this->check($name, 'pass', 'Les versions avec et sans www mènent à une seule adresse', 5, 5);
        }
        if ($other['status'] === 0 || $other['status'] >= 400) {
            return $this->check($name, 'warning', "La version {$alt} existe mais ne fonctionne pas en HTTPS", 0, 5, $fix);
        }

        return $this->check($name, 'warning', 'Les versions avec et sans www répondent toutes les deux, sans redirection', 0, 5, $fix);
    }

    private function leavesHost(array $probe, string $host): bool
    {
        $target = $probe['status'] >= 300 && $probe['status'] < 400
            ? parse_url((string) $probe['location'], PHP_URL_HOST)
            : null;

        return is_string($target) && strtolower($target) !== $host;
    }

    private function body(string $url): ?string
    {
        try {
            $response = $this->fetcher->get($url, 6);

            return $response->successful() ? $this->fetcher->cappedBody($response) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function isSitemap(?string $body): bool
    {
        return $body !== null && (str_contains($body, '<urlset') || str_contains($body, '<sitemapindex'));
    }

    /** @return array<string, mixed> */
    private function check(string $name, string $status, string $message, int $points, int $max, ?string $fix = null): array
    {
        return ['name' => $name, 'status' => $status, 'message' => $message, 'points' => $points, 'maxPoints' => $max]
            + ($fix !== null ? ['fix' => $fix] : []);
    }
}
