<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * City pages share the same testimonials and case studies. Their headings and intros must
 * not present them as coming from businesses in that city ("What our clients in Chicago
 * say", "Hear from businesses in Paris", "Success stories from Dubai"...).
 */
class CityTestimonialAttributionTest extends TestCase
{
    use RefreshDatabase;

    private const EN_PATTERNS = [
        '/What (our )?clients in [A-Z]/',
        '/What Our (?!Moroccan )[A-Z][a-z]+( [A-Z][a-z]+)? Clients Say/',
        '/Hear from (businesses in [A-Z]|(?!Moroccan )[A-Z][a-z]+( [A-Z][a-z]+)? businesses)/',
        '/Success Stories (in|from) [A-Z]/i',
        '/helped (businesses (based )?in [A-Z]|(?!Moroccan )[A-Z][a-z]+( [A-Z][a-z]+)? businesses)/',
        '/See why (businesses in [A-Z]|[A-Z][a-z]+( [A-Z][a-z]+)? ?businesses) choose CodeSommet/',
        '/Trusted by (businesses in [A-Z]|(?!Moroccan )[A-Z][a-z]+( [A-Z][a-z]+)? businesses)/',
        '/Real results (from|delivered (for|with)) (businesses in )?(?!Moroccan )[A-Z]/',
        '/Contact our (?!team)[A-Z][a-z]+( [A-Z][a-z]+)? team/',
    ];

    private const FR_PATTERNS = [
        '/Ce que (nos|les) clients (de|d\'|à) [A-Z]/iu',
        '/Écoutez les\s+entreprises/u',
        '/aidé des entreprises/u',
        '/Histoires de (succès|réussite) (de|à|d\')/iu',
        '/Approuvé par les entreprises (de|d\')/iu',
        '/résultats (obtenus avec des entreprises|réels) (de |d\')/iu',
        '/Contactez notre équipe (de |d\')[A-Z]/u',
    ];

    private function cityPaths(): array
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        preg_match_all('#<loc>https?://[^/<]+(/en/web-development-company/[^<]+)</loc>#', $xml, $m);

        // The worldwide page is not tied to one city ("Success stories from around the world").
        return array_values(array_filter(
            array_unique($m[1]),
            fn ($p) => $p !== '/en/web-development-company/worldwide'
        ));
    }

    private function mainText(string $html): string
    {
        $html = preg_replace('#<(script|style|svg)\b.*?</\1>#s', '', $html);

        return preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public function test_en_city_pages_do_not_attribute_testimonials_to_the_city(): void
    {
        $paths = $this->cityPaths();
        $this->assertGreaterThan(30, count($paths));

        foreach ($paths as $path) {
            $text = $this->mainText($this->get($path)->assertOk()->getContent());
            foreach (self::EN_PATTERNS as $re) {
                $this->assertDoesNotMatchRegularExpression($re, $text, "{$path} matches {$re}");
            }
        }
    }

    /**
     * The "Our Approach" sections on city pages describe how we would build a project.
     * They must not read as delivered projects: no "How We Built", no invented volumes,
     * no "Success Story" badge and no fixed project duration.
     */
    public function test_city_approach_sections_are_not_presented_as_delivered_projects(): void
    {
        $forbidden = [
            '/How We Built/',
            '/Comment Nous Avons Construit/i',
            '/\b(Billion|Milliards?)\b/',
            '/Series B|Série B/',
            '/\b[0-9]+M (Players|de Joueurs)/',
            '/>\s*(Success Story|Histoire de réussite)\s*</',
            '/<span>[0-9]+ (months|mois)<\/span>/',
        ];

        foreach ($this->cityPaths() as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $pages = [$path => $html];
            if (preg_match('#<link rel="alternate" hreflang="fr" href="https?://[^/"]+([^"]+)"#', $html, $m)) {
                $pages[$m[1]] = $this->get($m[1])->assertOk()->getContent();
            }
            foreach ($pages as $p => $body) {
                foreach ($forbidden as $re) {
                    $this->assertDoesNotMatchRegularExpression($re, $body, "{$p} matches {$re}");
                }
            }
        }
    }

    public function test_fr_city_pages_do_not_attribute_testimonials_to_the_city(): void
    {
        foreach ($this->cityPaths() as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            if (! preg_match('#<link rel="alternate" hreflang="fr" href="https?://[^/"]+([^"]+)"#', $html, $m)) {
                continue;
            }
            $text = $this->mainText($this->get($m[1])->assertOk()->getContent());
            foreach (self::FR_PATTERNS as $re) {
                $this->assertDoesNotMatchRegularExpression($re, $text, "{$m[1]} matches {$re}");
            }
        }
    }
}
