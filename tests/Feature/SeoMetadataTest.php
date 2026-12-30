<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Garanties SEO : métadonnées, indexabilité, sitemap et données structurées.
 */
class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Échantillon représentatif de chaque groupe de pages (chemins internes ;
     * les requêtes passent par lurl() → URL publique FR, ex. /about → /a-propos,
     * les anciens chemins redirigeant en 301).
     */
    private const SAMPLE_PAGES = [
        '/',
        '/about',
        '/contact',
        '/get-quote',
        '/our-work',
        '/industries',
        '/locations',
        '/tools',
        '/blog',
        '/legal/privacy-policy',
        '/legal/terms-of-service',
        '/services/saas-platform-development',
        '/services/ecommerce-website-development',
        '/web-development-company/casablanca',
        '/web-development-company/paris',
        '/tools/word-counter',
        '/tools/website-analyzer',
        '/our-work/hssabek',
        '/our-work/akoubri',
        '/our-work/mednoukhal',
        '/our-work/koora-daily',
        '/our-work/ausbildungo',
        '/our-work/authentic-morocco-adventures',
    ];

    public function test_all_public_page_groups_return_200(): void
    {
        foreach (self::SAMPLE_PAGES as $url) {
            $this->get(lurl($url))->assertOk();
        }
    }

    public function test_indexable_pages_have_title_description_canonical_and_single_h1(): void
    {
        foreach (self::SAMPLE_PAGES as $url) {
            $html = $this->get(lurl($url))->getContent();

            $this->assertMatchesRegularExpression('/<title[^>]*>[^<]{5,}<\/title>/', $html, "$url : titre manquant");
            $this->assertMatchesRegularExpression('/<meta name="description"\s+content="[^"]{20,}"/s', $html, "$url : meta description manquante");

            preg_match('/<link rel="canonical" href="([^"]+)"/', $html, $m);
            $this->assertNotEmpty($m[1] ?? null, "$url : canonical manquante");
            $this->assertStringStartsWith('http', $m[1], "$url : canonical non absolue");

            $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), "$url : nombre de H1 différent de 1");

            $this->assertMatchesRegularExpression('/<meta name="robots" content="index, follow"/', $html, "$url : robots inattendu");
        }
    }

    public function test_titles_and_descriptions_are_unique_across_sample(): void
    {
        $titles = [];
        $descriptions = [];
        foreach (self::SAMPLE_PAGES as $url) {
            $html = $this->get(lurl($url))->getContent();
            preg_match('/<title[^>]*>(.*?)<\/title>/s', $html, $t);
            preg_match('/<meta name="description"\s+content="([^"]*)"/s', $html, $d);
            $titles[$url] = trim($t[1] ?? '');
            $descriptions[$url] = trim($d[1] ?? '');
        }

        $this->assertSameSize($titles, array_unique($titles), 'Titres dupliqués : '.json_encode(array_diff_key($titles, array_unique($titles))));
        $this->assertSameSize($descriptions, array_unique($descriptions), 'Descriptions dupliquées');
    }

    public function test_json_ld_blocks_are_valid_json(): void
    {
        foreach (['/', '/services/saas-platform-development', '/tools/word-counter', '/web-development-company/paris'] as $url) {
            $html = $this->get(lurl($url))->getContent();
            preg_match_all('/<script[^>]*application\/ld\+json[^>]*>(.*?)<\/script>/is', $html, $blocks);
            $this->assertNotEmpty($blocks[1], "$url : aucun JSON-LD");
            foreach ($blocks[1] as $block) {
                $this->assertNotNull(json_decode(trim($block)), "$url : JSON-LD invalide");
            }
        }
    }

    public function test_service_page_has_service_and_breadcrumb_schema(): void
    {
        $html = $this->get(lurl('/services/saas-platform-development'))->getContent();
        $this->assertStringContainsString('"@type":"Service"', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
    }

    public function test_tool_page_has_webapplication_schema(): void
    {
        $html = $this->get(lurl('/tools/word-counter'))->getContent();
        $this->assertStringContainsString('"@type":"WebApplication"', $html);
    }

    public function test_blog_preview_is_noindexed(): void
    {
        $this->get('/blog/preview')
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_admin_login_is_noindexed(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_sitemap_is_valid_and_excludes_private_urls(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = $response->getContent();
        $this->assertNotFalse(simplexml_load_string($xml), 'Sitemap : XML invalide');

        $this->assertStringNotContainsString('/admin', $xml);
        $this->assertStringNotContainsString('/blog/preview', $xml);
        $this->assertStringNotContainsString('doha', $xml);
        $this->assertStringNotContainsString('kuwait-city', $xml);

        // Toutes les pages de l'échantillon indexable figurent dans le sitemap.
        $base = rtrim(config('app.url'), '/');
        foreach (self::SAMPLE_PAGES as $url) {
            $public = lurl($url);
            $expected = $public === '/' ? $base : $base.$public;
            $this->assertStringContainsString("<loc>{$expected}</loc>", $xml, "Sitemap : $url absent");
        }
    }

    public function test_sitemap_includes_published_posts_only(): void
    {
        BlogPost::create([
            'title' => 'Article publié', 'slug' => 'article-publie', 'content' => 'Contenu.',
            'status' => 'published', 'published_at' => now()->subDay(), 'author' => 'CodeSommet',
        ]);
        BlogPost::create([
            'title' => 'Brouillon', 'slug' => 'brouillon-test', 'content' => 'Contenu.',
            'status' => 'draft', 'author' => 'CodeSommet',
        ]);

        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('/blog/article-publie', $xml);
        $this->assertStringNotContainsString('brouillon-test', $xml);
    }

    public function test_published_post_is_indexable_with_blogposting_schema(): void
    {
        BlogPost::create([
            'title' => 'Un article de test', 'slug' => 'un-article-de-test',
            'excerpt' => 'Résumé de test pour la meta description de cet article.',
            'content' => '<p>Contenu de test.</p>',
            'status' => 'published', 'published_at' => now()->subDay(), 'author' => 'CodeSommet',
        ]);

        $html = $this->get('/blog/un-article-de-test')->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"BlogPosting"', $html);
        $this->assertStringContainsString('"mainEntityOfPage"', $html);
        $this->assertStringContainsString('property="og:type" content="article"', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow"', $html);
    }

    public function test_draft_post_is_not_public(): void
    {
        BlogPost::create([
            'title' => 'Brouillon privé', 'slug' => 'brouillon-prive', 'content' => 'x',
            'status' => 'draft', 'author' => 'CodeSommet',
        ]);

        $this->get('/blog/brouillon-prive')->assertNotFound();
    }

    public function test_removed_city_routes_return_404(): void
    {
        $this->get('/web-development-company/doha')->assertNotFound();
        $this->get('/web-development-company/kuwait-city')->assertNotFound();
    }

    public function test_mismatched_case_studies_are_noindexed_and_out_of_sitemap(): void
    {
        // The list is intentionally empty today (config/pages.php); assert the
        // config shape so this test always performs assertions instead of
        // silently iterating zero times (was PHPUnit-risky).
        $slugs = config('pages.noindexed_case_studies');
        $this->assertIsArray($slugs);

        foreach ($slugs as $slug) {
            $this->get(lurl("/our-work/{$slug}"))
                ->assertOk()
                ->assertSee('noindex, follow', false);
        }

        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach ($slugs as $slug) {
            $this->assertStringNotContainsString(lurl("/our-work/{$slug}").'<', $xml, "Sitemap contient la page noindexée {$slug}");
        }
    }

    public function test_get_quote_has_organization_schema(): void
    {
        $html = $this->get(lurl('/get-quote'))->getContent();
        $this->assertStringContainsString('"@type":"Organization"', $html);
        $this->assertStringContainsString('"@type":"WebSite"', $html);
    }

    /** Ahrefs : « Title too long » (> 60) et « Meta description too long » (> 160, marge à 155). */
    public function test_titles_and_descriptions_fit_serp_lengths(): void
    {
        foreach (array_merge(self::SAMPLE_PAGES, ['/tools/ngram-extractor', '/tools/ai-crawler-access-checker', '/our-work/dental-pro']) as $url) {
            $html = $this->get(lurl($url))->getContent();
            preg_match('/<title[^>]*>(.*?)<\/title>/s', $html, $t);
            preg_match('/<meta name="description"\s+content="([^"]*)"/s', $html, $d);
            $title = html_entity_decode(trim($t[1] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $description = html_entity_decode(trim($d[1] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

            $this->assertLessThanOrEqual(60, mb_strlen($title), "$url : titre trop long ($title)");
            $this->assertLessThanOrEqual(155, mb_strlen($description), "$url : meta description trop longue");
        }
    }

    /** Pas de Product sans offers/review/aggregateRating : Google le marque invalide. */
    public function test_case_study_has_creative_work_schema_and_content_pages_have_article_schema(): void
    {
        $case = $this->get(lurl('/our-work/dental-pro'))->getContent();
        $this->assertStringContainsString('"@type":"CreativeWork"', $case);
        $this->assertStringNotContainsString('"@type":"Product"', $case);
        $this->assertStringContainsString('"@type":"Article"', $this->get(lurl('/tools/canonical-checker'))->getContent());
        $this->assertStringContainsString('"@type":"Article"', $this->get(lurl('/legal/acceptable-use'))->getContent());
    }

    /** cal.com/code-sommet répond 404 (le compte est sur cal.eu) ; wa.me redirige (302). */
    public function test_no_links_to_dead_or_redirecting_contact_urls(): void
    {
        foreach (['/services/saas-platform-development', '/web-development-company/casablanca', '/tools/word-counter', '/'] as $url) {
            $html = $this->get(lurl($url))->getContent();
            $this->assertStringNotContainsString('https://cal.com/code-sommet', $html, "$url : lien Cal.com 404");
            $this->assertStringNotContainsString('https://wa.me/', $html, "$url : lien wa.me (redirection)");
        }
    }
}
