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
 *   - blog : interface EN sous /en/blog, articles gérés dans l'admin (canonique FR), admin sans version EN ;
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
     * /en/blog reste accessible (interface EN) mais n'est pas indexé tant qu'il
     * liste des articles français (config localization.noindex_translations) :
     * noindex, follow, aucune hreflang, et /blog ne déclare plus d'alternative EN.
     */
    public function test_blog_index_exists_in_english_but_is_not_indexed(): void
    {
        $html = $this->get('/en/blog')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="en"', $html);
        $this->assertStringContainsString('Web Development Blog', $html);
        $this->assertStringNotContainsString('Blog Développement Web,', $html);
        $this->assertSame($this->base().'/en/blog', $this->canonical($html));
        $this->assertStringContainsString('<meta name="robots" content="noindex, follow"', $html);
        $this->assertStringContainsString('<meta name="googlebot" content="noindex, follow"', $html);
        $this->assertSame([], $this->hreflangs($html));

        $fr = $this->get('/blog')->assertOk()->getContent();
        $this->assertStringContainsString('<meta name="robots" content="index, follow"', $fr);
        $this->assertSame([], $this->hreflangs($fr));
    }

    public function test_blog_article_has_one_canonical_and_no_hreflang_in_both_languages(): void
    {
        $category = \App\Models\Category::create(['name' => 'Test', 'slug' => 'test']);
        $post = \App\Models\BlogPost::create(['title' => 'Article', 'slug' => 'un-article', 'excerpt' => 'Résumé', 'content' => '<p>Contenu</p>', 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay()]);

        foreach (["/blog/{$post->slug}", "/en/blog/{$post->slug}"] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame([], $this->hreflangs($html), $url);
            $this->assertSame($this->base()."/blog/{$post->slug}", $this->canonical($html), $url);
        }
    }

    /**
     * Régression prod (Ahrefs 24/11 : 8 « OG URL ≠ canonique », 8 « absente du
     * sitemap ») : localize_links() réécrivait <link rel="canonical"> des
     * articles /en/blog/* vers /en/… — uniquement sous le domaine codesommet.com.
     */
    public function test_en_blog_article_keeps_fr_canonical_under_production_domain(): void
    {
        config(['app.url' => 'https://codesommet.com']);
        \Illuminate\Support\Facades\URL::forceRootUrl('https://codesommet.com');
        $category = \App\Models\Category::create(['name' => 'Test', 'slug' => 'test']);
        \App\Models\BlogPost::create(['title' => 'Article', 'slug' => 'un-article', 'excerpt' => 'Résumé', 'content' => '<p>Contenu</p>', 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay()]);

        $html = $this->get('/en/blog/un-article')->assertOk()->getContent();
        preg_match('#<meta property="og:url" content="([^"]+)"#', $html, $og);

        $this->assertSame('https://codesommet.com/blog/un-article', $this->canonical($html));
        $this->assertSame($this->canonical($html), $og[1] ?? null, 'og:url must equal the canonical');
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

        // Blog : index FR seulement (/en/blog en noindex) ; articles uniquement sur leur URL canonique FR.
        $this->assertStringContainsString("<loc>{$base}/blog</loc>", $xml);
        $this->assertStringNotContainsString("<loc>{$base}/en/blog</loc>", $xml);
        $this->assertStringNotContainsString("{$base}/en/blog\"", $xml);
        $this->assertDoesNotMatchRegularExpression('#<loc>[^<]*/en/blog/#', $xml);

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
