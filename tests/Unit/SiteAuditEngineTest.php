<?php

namespace Tests\Unit;

use App\Services\Audit\ConsolePredictor;
use App\Services\Audit\CspPolicy;
use App\Services\Audit\KeywordAnalysis;
use App\Services\Audit\ResourceInventory;
use App\Services\Audit\SerpPreview;
use App\Services\Audit\SpeedEstimator;
use App\Services\Audit\TechDetector;
use App\Services\Audit\UrlResolver;
use App\Services\HtmlDocument;
use PHPUnit\Framework\TestCase;

/**
 * Briques de l'audit complet de l'Analyseur de site : évaluateur CSP,
 * prédiction des erreurs console, largeur SERP, mots-clés, technologies,
 * courbe de score Lighthouse. Aucun accès réseau.
 */
class SiteAuditEngineTest extends TestCase
{
    private const PAGE = 'https://www.exemple.ma/services/';

    public function test_url_resolver_handles_relative_paths_and_base(): void
    {
        $this->assertSame('https://www.exemple.ma/services/a.js', UrlResolver::resolve('a.js', self::PAGE));
        $this->assertSame('https://www.exemple.ma/img/b.png', UrlResolver::resolve('../img/b.png', self::PAGE));
        $this->assertSame('https://cdn.x.com/c.css', UrlResolver::resolve('//cdn.x.com/c.css', self::PAGE));
        $this->assertSame('https://static.exemple.ma/d.js', UrlResolver::resolve('d.js', self::PAGE, 'https://static.exemple.ma/'));
        $this->assertNull(UrlResolver::resolve('data:image/png;base64,xx', self::PAGE));
        $this->assertSame('exemple.co.uk', UrlResolver::site('cdn.exemple.co.uk'));
    }

    public function test_csp_blocks_unlisted_hosts_and_inline_scripts(): void
    {
        $csp = new CspPolicy("default-src 'self'; script-src 'self' https://www.googletagmanager.com; img-src *", self::PAGE);

        $this->assertNull($csp->blocksUrl(['script-src-elem', 'script-src', 'default-src'], 'https://www.exemple.ma/app.js'));
        $this->assertNull($csp->blocksUrl(['script-src-elem', 'script-src', 'default-src'], 'https://www.googletagmanager.com/gtm.js?id=1'));
        $this->assertNotNull($csp->blocksUrl(['script-src-elem', 'script-src', 'default-src'], 'https://static.cloudflareinsights.com/beacon.min.js'));
        $this->assertNull($csp->blocksUrl(['img-src', 'default-src'], 'https://images.autre.com/x.webp'));
        $this->assertNotNull($csp->blocksInline(['script-src-elem', 'script-src', 'default-src']));
    }

    public function test_csp_nonce_disables_unsafe_inline_and_hash_allows_script(): void
    {
        $code = 'console.log(1)';
        $hash = base64_encode(hash('sha256', $code, true));
        $csp = new CspPolicy("script-src 'self' 'unsafe-inline' 'nonce-abc' 'sha256-{$hash}'", self::PAGE);

        $this->assertNotNull($csp->blocksInline(['script-src'], false, 'autre'), 'unsafe-inline ignoré en présence d\'un nonce');
        $this->assertNull($csp->blocksInline(['script-src'], true, 'autre'));
        $this->assertNull($csp->blocksInline(['script-src'], false, $hash));
    }

    public function test_csp_wildcard_subdomain_and_strict_dynamic(): void
    {
        $csp = new CspPolicy("script-src *.exemple.ma 'strict-dynamic' 'nonce-x'", self::PAGE);
        $this->assertNotNull($csp->blocksUrl(['script-src'], 'https://cdn.exemple.ma/a.js', false, true), 'strict-dynamic ignore la liste d\'hôtes');
        $this->assertNull($csp->blocksUrl(['script-src'], 'https://cdn.exemple.ma/a.js', true, true));

        $plain = new CspPolicy('script-src *.exemple.ma', self::PAGE);
        $this->assertNull($plain->blocksUrl(['script-src'], 'https://cdn.exemple.ma/a.js'));
        $this->assertNotNull($plain->blocksUrl(['script-src'], 'https://exemple.com/a.js'));
    }

    public function test_console_predicts_404_mixed_content_csp_and_preload(): void
    {
        $html = <<<'HTML'
<!doctype html><html><head>
<link rel="preload" href="/f.woff2" as="font">
<link rel="preload" href="/x.css">
<script src="/missing.js"></script>
<script src="http://insecure.example.org/lib.js"></script>
<script src="https://static.cloudflareinsights.com/beacon.min.js" defer></script>
</head><body><img src="/ok.png" alt="x"></body></html>
HTML;
        $inv = ResourceInventory::collect(HtmlDocument::fromHtml($html), self::PAGE);
        $resources = array_map(function ($r) {
            $r['status'] = str_contains($r['url'], 'missing') ? 404 : 200;

            return $r;
        }, $inv['resources']);

        $items = ConsolePredictor::predict(self::PAGE, $inv, $resources, ['content-security-policy' => "script-src 'self'"], null);
        $messages = implode("\n", array_column($items, 'message'));

        $this->assertStringContainsString('status of 404', $messages);
        $this->assertStringContainsString('Mixed Content', $messages);
        $this->assertStringContainsString("Refused to load the script 'https://static.cloudflareinsights.com/beacon.min.js'", $messages);
        $this->assertStringContainsString('credentials mode does not match', $messages);
        $this->assertStringContainsString('must have a valid `as` value', $messages);
        $this->assertSame('error', $items[0]['level'], 'erreurs listées en premier');
    }

    public function test_inventory_flags_blocking_scripts_forms_and_duplicates(): void
    {
        $html = <<<'HTML'
<!doctype html><html><head><title>A</title><title>B</title>
<script src="/sync.js"></script><script src="/d.js" defer></script>
<link rel="stylesheet" href="/print.css" media="print"><link rel="stylesheet" href="/main.css">
</head><body>
<form action="http://exemple.ma/send"><input type="text" name="q"><input type="password" id="p"><label for="p">Mot de passe</label></form>
<div id="a"></div><div id="a"></div>
<a href="/x"><svg></svg></a><a href="/y">cliquez ici</a>
<button><svg></svg></button>
</body></html>
HTML;
        $inv = ResourceInventory::collect(HtmlDocument::fromHtml($html), self::PAGE);
        $by = [];
        foreach ($inv['resources'] as $r) {
            $by[basename($r['url'])] = $r;
        }

        $this->assertTrue($by['sync.js']['blocking']);
        $this->assertFalse($by['d.js']['blocking']);
        $this->assertFalse($by['print.css']['blocking']);
        $this->assertTrue($by['main.css']['blocking']);
        $this->assertSame(2, $inv['titleCount']);
        $this->assertSame(1, $inv['forms']['insecureAction']);
        $this->assertSame(1, $inv['forms']['inputsWithoutLabel']);
        $this->assertSame(1, $inv['forms']['passwordNoAutocomplete']);
        $this->assertSame(1, $inv['duplicateIdCount']);
        $this->assertSame(1, $inv['anchors']['empty']);
        $this->assertSame(['cliquez ici' => 1], $inv['anchors']['generic']);
        $this->assertSame(1, $inv['buttonsWithoutName']);
    }

    public function test_serp_width_truncates_long_titles(): void
    {
        $short = SerpPreview::build('Agence web à Casablanca', 'Courte description.', self::PAGE);
        $this->assertFalse($short['titleTruncated']);

        $long = SerpPreview::build(str_repeat('Création de sites web professionnels ', 4), '', self::PAGE);
        $this->assertTrue($long['titleTruncated']);
        $this->assertStringEndsWith('…', $long['titleDisplay']);
        $this->assertLessThanOrEqual(SerpPreview::TITLE_PX, SerpPreview::width($long['titleDisplay'], SerpPreview::TITLE_FONT));
        $this->assertSame('https://www.exemple.ma › services', $long['displayUrl']);
    }

    public function test_keywords_do_not_cross_block_boundaries(): void
    {
        $text = "Création de site web à Casablanca\nNotre agence crée votre site web rapide.\nSite web vitrine ou e-commerce : site web sur mesure.\nVisit our account\nVisit our account";
        $k = KeywordAnalysis::analyze($text, 'Création site web Maroc', 'Création de site web', 'Agence de site web', 'https://x.ma/creation-site-web');

        $this->assertSame('site web', $k['primary']['term']);
        $this->assertTrue($k['primary']['inTitle']);
        $this->assertTrue($k['primary']['inUrl']);
        $this->assertNotContains('account visit', array_column($k['bigrams'], 'term'));
    }

    public function test_tech_detector_flags_vulnerable_jquery_and_eol_php(): void
    {
        $html = '<script src="/wp-includes/js/jquery/jquery-1.12.4.min.js"></script><script async src="https://www.googletagmanager.com/gtag/js?id=G-ABC1234"></script>';
        $t = TechDetector::detect($html, ['x-powered-by' => 'PHP/7.4.33'], [], 'WordPress 6.1');

        $this->assertContains('WordPress', $t['cms']);
        $this->assertContains('Google Analytics 4', $t['analytics']);
        $this->assertNotEmpty($t['vulnerable']);
        $this->assertSame('7.4.33', $t['phpEol']['version']);
        $this->assertTrue($t['versionDisclosure']);
    }

    public function test_lighthouse_log_normal_curve(): void
    {
        $this->assertEqualsWithDelta(0.9, SpeedEstimator::logNormal(2500, 2500, 4000), 0.005);
        $this->assertEqualsWithDelta(0.5, SpeedEstimator::logNormal(4000, 2500, 4000), 0.005);
        $this->assertLessThan(0.2, SpeedEstimator::logNormal(9000, 2500, 4000));
    }
}
