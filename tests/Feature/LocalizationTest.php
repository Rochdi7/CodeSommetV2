<?php

namespace Tests\Feature;

use App\Support\Localizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Version FR / EN du site (config/localization.php, LocalizeRequest,
 * LocalizedUrlGenerator, Localizer).
 *
 *   - FR (défaut) à la racine avec slugs français, EN sous /en (slugs anglais
 *     = chemins internes historiques) ;
 *   - anciennes URL internes sans préfixe → 301 vers le slug FR (query conservée) ;
 *   - blog bilingue : chaque article est servi sous l'URL de sa langue, traductions
 *     reliées par translation_group (voir BlogTranslationsTest) ; admin sans version EN ;
 *   - canonical + hreflang réciproques, sélecteur de langue, sitemap bilingue.
 *
 * Aucune requête HTTP externe.
 */
class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        app()->setLocale(Localizer::defaultLocale());
        parent::tearDown();
    }

    /** Un échantillon par type de page : [chemin interne, slug public FR attendu]. */
    public static function pageTypes(): array
    {
        return [
            'core: about' => ['/about', '/a-propos'],
            'core: get-quote' => ['/get-quote', '/devis-site-web'],
            'core: tools index' => ['/tools', '/outils'],
            'service' => ['/services/seo-maroc', '/services/agence-seo-maroc'],
            'service: ecommerce' => ['/services/ecommerce-website-development', '/services/creation-site-ecommerce-maroc'],
            'city' => ['/web-development-company/casablanca', '/agence-web-casablanca'],
            'city: international' => ['/web-development-company/london', '/developpement-web-londres'],
            'tool' => ['/tools/word-counter', '/outils/compteur-de-mots'],
            'case study' => ['/our-work/akoubri', '/realisations/akoubri'],
            'case study video' => ['/our-work/akoubri/video', '/realisations/akoubri/video'],
            'legal' => ['/legal/privacy-policy', '/legal/politique-de-confidentialite'],
        ];
    }

    private function base(): string
    {
        return rtrim((string) config('app.url'), '/');
    }

    private function pathOf(string $url): string
    {
        $parts = parse_url($url);

        return ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');
    }

    /** @return array<string,string> hreflang => href */
    private function hreflangs(string $html): array
    {
        preg_match_all('#<link rel="alternate" hreflang="([^"]+)" href="([^"]+)"#', $html, $m, PREG_SET_ORDER);

        $out = [];
        foreach ($m as $set) {
            $out[$set[1]] = $set[2];
        }

        return $out;
    }

    private function canonical(string $html): ?string
    {
        return preg_match('#<link rel="canonical" href="([^"]+)"#', $html, $m) ? $m[1] : null;
    }

    // ─── FR slugs, old URLs, EN pages ──────────────────────────────────────

    #[DataProvider('pageTypes')]
    public function test_fr_slug_is_served_and_old_url_301s_to_it_with_query(string $internal, string $fr): void
    {
        $this->assertSame($fr, Localizer::toFr($internal), 'config map drifted');

        $this->get($fr)->assertOk();

        $response = $this->get($internal.'?utm_source=news&utm_medium=email');
        $response->assertStatus(301);
        $this->assertSame($fr.'?utm_source=news&utm_medium=email', $this->pathOf((string) $response->headers->get('Location')));

        // Sans query : aucune « ? » ajoutée.
        $this->assertSame($fr, $this->pathOf((string) $this->get($internal)->headers->get('Location')));
    }

    public function test_old_url_is_not_redirected_for_post(): void
    {
        // Seuls GET/HEAD sont redirigés : un POST vers un ancien chemin n'est pas transformé en 301.
        $this->assertNotSame(301, $this->post('/about')->getStatusCode());
    }

    #[DataProvider('pageTypes')]
    public function test_en_page_is_served_in_english(string $internal): void
    {
        $html = $this->get('/en'.$internal)->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<html[^>]*\blang="en"#', $html);
        $this->assertSame($this->base().'/en'.$internal, $this->canonical($html));
    }

    public function test_en_home_and_fr_home(): void
    {
        $this->assertMatchesRegularExpression('#<html[^>]*\blang="en"#', $this->get('/en')->assertOk()->getContent());
        $this->assertMatchesRegularExpression('#<html[^>]*\blang="fr"#', $this->get('/')->assertOk()->getContent());
        $this->assertMatchesRegularExpression('#<html[^>]*\blang="fr"#', $this->get('/a-propos')->assertOk()->getContent());
    }

    public function test_pages_without_english_version_404_under_en(): void
    {
        $this->get('/en/blog/preview')->assertNotFound();
        $this->get('/en/admin/login')->assertNotFound();
        // Un slug FR n'existe pas sous /en.
        $this->get('/en/a-propos')->assertNotFound();
    }

    // ─── Canonical + hreflang ──────────────────────────────────────────────

    public function test_fr_and_en_pages_declare_reciprocal_hreflang(): void
    {
        $fr = $this->base().'/outils/compteur-de-mots';
        $en = $this->base().'/en/tools/word-counter';

        $frHtml = $this->get('/outils/compteur-de-mots')->assertOk()->getContent();
        $enHtml = $this->get('/en/tools/word-counter')->assertOk()->getContent();

        $this->assertSame($fr, $this->canonical($frHtml));
        $this->assertSame($en, $this->canonical($enHtml));

        $expected = ['fr' => $fr, 'en' => $en, 'x-default' => $fr];
        $this->assertSame($expected, $this->hreflangs($frHtml), 'FR page hreflang set');
        $this->assertSame($expected, $this->hreflangs($enHtml), 'EN page hreflang set (reciprocal)');

        $this->assertStringContainsString('property="og:locale" content="fr_FR"', $frHtml);
        $this->assertStringContainsString('property="og:locale" content="en_US"', $enHtml);
    }

    public function test_home_hreflang_points_to_root_and_en(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(
            ['fr' => $this->base(), 'en' => $this->base().'/en', 'x-default' => $this->base()],
            $this->hreflangs($html)
        );
    }

    /**
     * Blog bilingue (décembre 2026) : /en/blog liste les articles anglais et est
     * indexé, avec hreflang réciproques vers /blog.
     */
    public function test_blog_index_is_indexed_in_both_languages_with_hreflang(): void
    {
        $html = $this->get('/en/blog')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="en"', $html);
        $this->assertStringContainsString('Web Development Blog', $html);
        $this->assertStringNotContainsString('Blog Développement Web,', $html);
        $this->assertSame($this->base().'/en/blog', $this->canonical($html));
        $this->assertStringContainsString('<meta name="robots" content="index, follow"', $html);
        $expected = ['fr' => $this->base().'/blog', 'en' => $this->base().'/en/blog', 'x-default' => $this->base().'/blog'];
        $this->assertSame($expected, $this->hreflangs($html));

        $fr = $this->get('/blog')->assertOk()->getContent();
        $this->assertStringContainsString('<meta name="robots" content="index, follow"', $fr);
        $this->assertSame($expected, $this->hreflangs($fr));
    }

    /** Article sans traduction : une seule URL (sa langue), aucune hreflang ; l'autre langue redirige. */
    public function test_untranslated_blog_article_has_one_canonical_and_no_hreflang(): void
    {
        $category = \App\Models\Category::create(['name' => 'Test', 'slug' => 'test']);
        $post = \App\Models\BlogPost::create(['title' => 'Article', 'slug' => 'un-article', 'excerpt' => 'Résumé', 'content' => '<p>Contenu</p>', 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay()]);

        $html = $this->get("/blog/{$post->slug}")->assertOk()->getContent();
        $this->assertSame([], $this->hreflangs($html));
        $this->assertSame($this->base()."/blog/{$post->slug}", $this->canonical($html));

        $this->get("/en/blog/{$post->slug}")->assertStatus(301)->assertRedirect($this->base()."/blog/{$post->slug}");
    }

    /**
     * Régression prod (Ahrefs 24/11 : « OG URL ≠ canonique ») : sous le domaine
     * codesommet.com, canonique et og:url d'un article doivent rester identiques.
     */
    public function test_blog_article_og_url_equals_canonical_under_production_domain(): void
    {
        config(['app.url' => 'https://codesommet.com']);
        \Illuminate\Support\Facades\URL::forceRootUrl('https://codesommet.com');
        $category = \App\Models\Category::create(['name' => 'Test', 'slug' => 'test']);
        \App\Models\BlogPost::create(['title' => 'Article', 'slug' => 'un-article', 'excerpt' => 'Résumé', 'content' => '<p>Contenu</p>', 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay()]);
        \App\Models\BlogPost::create(['title' => 'An article', 'slug' => 'an-article', 'language' => 'en', 'excerpt' => 'Summary', 'content' => '<p>Content</p>', 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay()]);

        foreach (['/blog/un-article' => 'https://codesommet.com/blog/un-article', '/en/blog/an-article' => 'https://codesommet.com/en/blog/an-article'] as $url => $canonical) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match('#<meta property="og:url" content="([^"]+)"#', $html, $og);
            $this->assertSame($canonical, $this->canonical($html), $url);
            $this->assertSame($canonical, $og[1] ?? null, "{$url}: og:url must equal the canonical");
        }
    }

    // ─── Language switcher ─────────────────────────────────────────────────

    public function test_switcher_links_to_same_page_in_other_language(): void
    {
        $fr = $this->get('/a-propos')->assertOk()->getContent();
        $this->assertStringContainsString('href="/en/about" hreflang="en"', $fr);
        $this->assertStringContainsString('href="/a-propos" hreflang="fr"', $fr);

        $en = $this->get('/en/about')->assertOk()->getContent();
        $this->assertStringContainsString('href="/a-propos" hreflang="fr"', $en);
        $this->assertStringContainsString('href="/en/about" hreflang="en"', $en);

        $city = $this->get('/en/web-development-company/casablanca')->assertOk()->getContent();
        $this->assertStringContainsString('href="/agence-web-casablanca" hreflang="fr"', $city);
    }

    public function test_switcher_on_blog_stays_on_the_blog(): void
    {
        $this->assertStringContainsString('href="/en/blog" hreflang="en"', $this->get('/blog')->assertOk()->getContent());
        $this->assertStringContainsString('href="/blog" hreflang="fr"', $this->get('/en/blog')->assertOk()->getContent());
    }

    // ─── URL generation ────────────────────────────────────────────────────

    public function test_route_helper_is_localized_per_locale(): void
    {
        app()->setLocale('fr');
        $this->assertSame('/a-propos', $this->pathOf(route('about')));
        $this->assertSame('/outils/compteur-de-mots', lurl('/tools/word-counter'));
        $this->assertSame('/realisations/akoubri', lurl('/our-work/akoubri'));
        $this->assertSame('/contact', lurl('/contact'));

        app()->setLocale('en');
        $this->assertSame('/en/about', $this->pathOf(route('about')));
        $this->assertSame('/en/tools/word-counter', lurl('/tools/word-counter'));
        $this->assertSame('/en/contact', lurl('/contact'));
        $this->assertSame('/en/blog', lurl('/blog'));
        $this->assertSame('/en/blog/un-article', lurl('/blog/un-article'));
        // Pages techniques : inchangées.
        $this->assertSame('/admin/login', $this->pathOf(route('admin.login')));
        $this->assertSame('/sitemap.xml', lurl('/sitemap.xml'));

        // Explicite, indépendant de la locale courante ; idempotent ; externes intacts.
        $this->assertSame('/a-propos?x=1#y', lurl('/about?x=1#y', 'fr'));
        $this->assertSame('/a-propos', lurl('/a-propos', 'fr'));
        $this->assertSame('https://example.com/about', lurl('https://example.com/about', 'fr'));
    }

    public function test_rendered_fr_page_has_no_leftover_internal_page_links(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match_all('#href="((?:https?://[^/"]+)?(/[^"?\#]*))#', $html, $m);
        $leftover = [];
        foreach ($m[2] as $i => $path) {
            $path = Localizer::normalize($path);
            // Un lien interne non localisé = page dont le slug FR diffère (il ferait un 301).
            if (Localizer::isPage($path) && Localizer::toFr($path) !== $path && Localizer::fromFr($path) === null) {
                $leftover[] = $m[1][$i];
            }
        }

        $this->assertSame([], array_values(array_unique($leftover)), 'Liens internes non localisés sur l\'accueil FR');
    }

    // ─── Sitemap ───────────────────────────────────────────────────────────

    public function test_sitemap_lists_fr_and_en_urls_with_alternates_and_no_old_urls(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($xml));

        $base = $this->base();
        foreach (['/a-propos', '/outils/compteur-de-mots', '/agence-web-casablanca', '/realisations/akoubri', '/legal/politique-de-confidentialite', '/services/agence-seo-maroc'] as $fr) {
            $this->assertStringContainsString("<loc>{$base}{$fr}</loc>", $xml, "FR {$fr} missing");
        }
        foreach (['/en', '/en/about', '/en/tools/word-counter', '/en/web-development-company/casablanca', '/en/our-work/akoubri'] as $en) {
            $this->assertStringContainsString("<loc>{$base}{$en}</loc>", $xml, "EN {$en} missing");
        }

        // Alternates xhtml:link (fr / en / x-default).
        $this->assertStringContainsString('xmlns:xhtml="http://www.w3.org/1999/xhtml"', $xml);
        foreach (['fr' => '/a-propos', 'en' => '/en/about', 'x-default' => '/a-propos'] as $lang => $path) {
            $this->assertMatchesRegularExpression(
                '#<xhtml:link rel="alternate" hreflang="'.preg_quote($lang, '#').'" href="'.preg_quote($base.$path, '#').'"\s*/>#',
                $xml,
                "alternate {$lang} for about missing"
            );
        }

        // Blog : index dans les deux langues, avec alternates réciproques.
        $this->assertStringContainsString("<loc>{$base}/blog</loc>", $xml);
        $this->assertStringContainsString("<loc>{$base}/en/blog</loc>", $xml);
        $this->assertStringContainsString('hreflang="en" href="'.$base.'/en/blog"', $xml);

        // Aucune ancienne URL interne (qui ferait un 301).
        preg_match_all('#<loc>([^<]+)</loc>#', $xml, $locs);
        $old = [];
        foreach ($locs[1] as $loc) {
            $path = Localizer::normalize((string) parse_url($loc, PHP_URL_PATH));
            if (Localizer::isPage($path) && Localizer::toFr($path) !== $path && Localizer::fromFr($path) === null) {
                $old[] = $loc;
            }
        }
        $this->assertSame([], $old, 'Sitemap lists old internal URLs');
    }

    // ─── Forms under /en ───────────────────────────────────────────────────

    public function test_post_en_contact_reaches_the_contact_controller(): void
    {
        RateLimiter::clear('contact');

        $response = $this->from('/en/contact')->post('/en/contact', ['name' => '', 'email' => 'not-an-email', 'message' => '']);

        $this->assertNotContains($response->getStatusCode(), [404, 405]);
        $response->assertStatus(302);
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
