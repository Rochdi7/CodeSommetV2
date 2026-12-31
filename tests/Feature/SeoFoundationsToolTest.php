<?php

namespace Tests\Feature;

use App\Services\Audit\CertificateInspector;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * /tools/domain-authority-checker = score de fondations SEO techniques :
 * les 6 contrôles et le barème publiés sur la page, sans aucune clé d'API.
 * Réseau et certificat simulés.
 */
class SeoFoundationsToolTest extends TestCase
{
    private const HOST = '8.8.8.8';

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        RateLimiter::clear('tools-api');
        RateLimiter::clear('tools-api-heavy');
        config([
            'services.moz.access_id' => null,
            'services.moz.secret_key' => null,
            'services.openpagerank.key' => null,
        ]);
    }

    private function certificate(?array $cert): void
    {
        $this->app->instance(CertificateInspector::class, new class($cert) extends CertificateInspector
        {
            public function __construct(private ?array $cert)
            {
            }

            public function inspect(string $host, array $ips, int $timeout = 5): ?array
            {
                return $this->cert;
            }
        });
    }

    private function cert(array $over = []): array
    {
        return $over + ['daysLeft' => 200, 'validTo' => '2099-01-01', 'issuer' => 'Test CA', 'matchesHost' => true];
    }

    private function scan(array $headers = []): \Illuminate\Testing\TestResponse
    {
        return $this->postJson('/api/tools/domain-authority-checker', ['domain' => self::HOST], $headers);
    }

    private function healthySite(): void
    {
        $this->certificate($this->cert());
        Http::fake(fn ($request) => match (true) {
            str_starts_with($request->url(), 'http://') => Http::response('', 301, ['Location' => 'https://8.8.8.8/']),
            str_ends_with($request->url(), '/robots.txt') => Http::response("User-agent: *\nAllow: /\n", 200),
            str_ends_with($request->url(), '/sitemap.xml') => Http::response('<urlset></urlset>', 200),
            default => Http::response('<html></html>', 200),
        });
    }

    public function test_healthy_site_gets_full_marks_without_any_api_key(): void
    {
        $this->healthySite();

        $response = $this->scan()->assertOk()
            ->assertJsonPath('score', 100)
            ->assertJsonPath('grade', 'A')
            ->assertJsonMissingPath('authorityMetric')
            ->assertJsonMissingPath('stats.domainAuthority');

        $points = collect($response->json('checks'))->pluck('maxPoints', 'name')->all();
        $this->assertSame([
            'Accessibilité du domaine' => 30, 'HTTPS' => 25, 'Certificat SSL' => 20,
            'Sitemap' => 10, 'Robots.txt' => 10, 'Redirection WWW' => 5,
        ], $points, 'must match the scale published in the page FAQ');
    }

    public function test_missing_files_and_plain_http_lose_the_published_points(): void
    {
        $this->certificate($this->cert());
        Http::fake(fn ($request) => str_contains($request->url(), '.txt') || str_contains($request->url(), '.xml')
            ? Http::response('', 404)
            : Http::response('<html></html>', 200));

        // HTTP sans redirection (-10), pas de sitemap (-10), pas de robots (-10).
        $this->scan()->assertOk()->assertJsonPath('score', 70);
    }

    public function test_html_error_page_is_not_accepted_as_robots_or_sitemap(): void
    {
        $this->certificate($this->cert());
        Http::fake(['*' => Http::response('<!doctype html><html></html>', 200)]);

        $byName = collect($this->scan()->assertOk()->json('checks'))->keyBy('name');
        $this->assertSame('warning', $byName['Robots.txt']['status']);
        $this->assertSame('warning', $byName['Sitemap']['status']);
    }

    public function test_expired_certificate_is_reported(): void
    {
        $this->certificate($this->cert(['daysLeft' => -3, 'validTo' => '2020-01-01']));
        Http::fake(fn ($request) => str_starts_with($request->url(), 'https://')
            ? throw new ConnectionException('cURL error 60: certificate has expired')
            : Http::response('', 301, ['Location' => 'https://8.8.8.8/']));

        $byName = collect($this->scan()->assertOk()->json('checks'))->keyBy('name');
        $this->assertSame('fail', $byName['Certificat SSL']['status']);
        $this->assertStringContainsString('expiré', $byName['Certificat SSL']['message']);
        $this->assertSame('pass', $byName['Accessibilité du domaine']['status']);
    }

    public function test_unreachable_domain_scores_zero(): void
    {
        $this->certificate(null);
        Http::fake(fn () => throw new ConnectionException('cURL error 7: refused'));

        $this->scan()->assertOk()->assertJsonPath('score', 0)->assertJsonPath('passed', false);
    }

    public function test_timeout_is_not_reported_as_missing_https(): void
    {
        $this->certificate(null);
        Http::fake(fn () => throw new ConnectionException('cURL error 28: Operation timed out'));

        $byName = collect($this->scan()->assertOk()->json('checks'))->keyBy('name');
        $this->assertStringContainsString('à temps', $byName['HTTPS']['message']);
        $this->assertStringContainsString('à temps', $byName['Certificat SSL']['message']);
    }

    public function test_english_page_gets_english_results(): void
    {
        $this->certificate($this->cert(['daysLeft' => 5]));
        Http::fake(['*' => Http::response('', 503)]);

        $json = json_encode($this->scan(['Referer' => url('/en/tools/domain-authority-checker')])->assertOk()->json(), JSON_UNESCAPED_UNICODE);
        foreach (['Accessibilité', 'Le serveur', 'Le certificat', 'Aucun', 'Barème', 'Redirection WWW', 'Renouvelez'] as $fr) {
            $this->assertStringNotContainsString($fr, $json);
        }
    }
}
