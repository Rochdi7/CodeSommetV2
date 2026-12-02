<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\SeoArticlesSeeder;
use Database\Seeders\SeoGuidesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Blog bilingue (décembre 2026) : chaque article est servi sous l'URL de sa langue,
 * les traductions partagent translation_group (hreflang réciproques, sitemap),
 * l'autre langue redirige en 301, et les articles français d'origine ne changent pas.
 */
class BlogTranslationsTest extends TestCase
{
    use RefreshDatabase;

    private const PAIRS = [
        'prix-site-web-maroc-combien-coute-la-creation-d-un-site-internet' => 'how-much-does-a-website-cost-in-morocco',
        'e-commerce-maroc-guide-lancer-boutique-en-ligne' => 'ecommerce-in-morocco-guide-to-launching-an-online-store',
        'site-web-fintech-7-elements-qui-rassurent-un-visiteur' => 'fintech-website-7-elements-that-reassure-visitors',
        'site-web-telemedecine-cabinet-clinique-que-doit-il-contenir' => 'telemedicine-website-for-clinics-what-to-include',
        'lms-sur-mesure-ou-produit-edtech-quelle-plateforme-e-learning' => 'custom-lms-vs-edtech-product-which-e-learning-platform',
        'site-immobilier-structurer-les-annonces-pour-le-seo-et-la-conversion' => 'real-estate-website-structure-listings-for-seo-and-conversion',
        'creer-une-plateforme-saas-mvp-multi-tenant-facturation-par-ou-commencer' => 'build-a-saas-platform-mvp-multi-tenancy-billing-where-to-start',
    ];

    private function base(): string
    {
        return rtrim(config('app.url'), '/');
    }

    /** Les 7 articles FR (seeders) + l'article invité anglais, comme en production. */
    private function seedBlog(): BlogPost
    {
        (new SeoArticlesSeeder())->sync(true);
        (new SeoGuidesSeeder())->sync(true);

        $travel = Category::create(['name' => 'Voyage', 'slug' => 'travel']);

        return BlogPost::create([
            'title' => 'How to Vet Morocco Tour Companies', 'slug' => 'vet-morocco-tour-companies',
            'excerpt' => 'Guest post.', 'author' => 'Guest Author', 'language' => 'fr',
            'content' => '<p><a href="https://www.partner-example.com/a.html">a</a> <a href="https://codesommet.com/">CodeSommet</a></p>',
            'featured_image' => 'blog/vet.webp', 'featured_image_alt' => 'Desert road',
            'category_id' => $travel->id, 'status' => 'published', 'published_at' => '2026-11-08 09:00:00',
        ]);
    }

    private function runDataMigration(): void
    {
        $migration = require database_path('migrations/2026_12_03_000002_publish_blog_translations.php');
        $migration->up();
    }

    private function snapshot(BlogPost $post): array
    {
        return $post->only(['slug', 'title', 'content', 'meta_title', 'meta_description', 'excerpt', 'status', 'category_id', 'featured_image', 'featured_image_alt'])
            + ['published_at' => $post->published_at?->toDateTimeString(), 'tags' => $post->tags()->pluck('name')->sort()->values()->all()];
    }

    private function hreflangs(string $html): array
    {
        preg_match_all('#<link rel="alternate" hreflang="([^"]+)" href="([^"]+)"#', $html, $m);

        return array_combine($m[1], $m[2]);
    }

    public function test_migration_creates_every_translation_without_touching_the_originals(): void
    {
        $this->seedBlog();
        $before = BlogPost::whereIn('slug', array_keys(self::PAIRS))->get()
            ->mapWithKeys(fn (BlogPost $p) => [$p->slug => $this->snapshot($p)]);

        $this->runDataMigration();
        $this->runDataMigration(); // idempotent

        $this->assertSame(16, BlogPost::count());
        foreach (self::PAIRS as $fr => $en) {
            $original = BlogPost::where('slug', $fr)->first();
            $translation = BlogPost::where('slug', $en)->first();
            $this->assertNotNull($translation, $en);
            $this->assertSame($before[$fr], $this->snapshot($original), "{$fr} changed");
            $this->assertSame('en', $translation->language);
            $this->assertSame($fr, $original->translation_group);
            $this->assertSame($fr, $translation->translation_group);
            $this->assertSame($original->category_id, $translation->category_id);
            $this->assertTrue($original->published_at->equalTo($translation->published_at));
            $this->assertSame($original->featured_image, $translation->featured_image);
        }

        $vet = BlogPost::where('slug', 'vet-morocco-tour-companies')->first();
        $vetFr = BlogPost::where('slug', 'comment-verifier-une-agence-de-circuits-au-maroc')->first();
        $this->assertSame('en', $vet->language);
        $this->assertSame('fr', $vetFr->language);
        $this->assertSame('vet-morocco-tour-companies', $vetFr->translation_group);
        $this->assertSame('vet-morocco-tour-companies', $vet->translation_group);
        $this->assertSame('Guest Author', $vetFr->author);
        $this->assertSame('Desert road', $vetFr->featured_image_alt);
        $this->assertSame($vet->category_id, $vetFr->category_id);
        $this->assertSame($vet->has_sponsored_links, $vetFr->has_sponsored_links);
        $this->assertSame(23, substr_count($vetFr->content, '<a href="https://'));
    }

    public function test_translations_are_skipped_when_the_original_is_missing(): void
    {
        $this->runDataMigration();

        $this->assertSame(0, BlogPost::count());
    }

    public function test_pages_redirects_and_hreflang(): void
    {
        $this->seedBlog();
        $this->runDataMigration();
        $fr = 'site-web-fintech-7-elements-qui-rassurent-un-visiteur';
        $en = self::PAIRS[$fr];
        $pair = ['fr' => $this->base()."/blog/{$fr}", 'en' => $this->base()."/en/blog/{$en}", 'x-default' => $this->base()."/blog/{$fr}"];

        $frHtml = $this->get("/blog/{$fr}")->assertOk()->getContent();
        $enHtml = $this->get("/en/blog/{$en}")->assertOk()->getContent();
        $this->assertSame($pair, $this->hreflangs($frHtml));
        $this->assertSame($pair, $this->hreflangs($enHtml));
        $this->assertStringContainsString('<link rel="canonical" href="'.$this->base()."/en/blog/{$en}\"", $enHtml);
        $this->assertStringContainsString('<html lang="en"', $enHtml);
        $this->assertStringContainsString('Frequently asked questions', $enHtml);
        $this->assertStringContainsString('"@type":"FAQPage"', $enHtml);
        // Le FAQPage garde sa clé @context (Blade la compilait comme directive).
        $this->assertStringContainsString('{"@context":"https://schema.org","@type":"FAQPage"', $enHtml);
        $this->assertStringContainsString('{"@context":"https://schema.org","@type":"FAQPage"', $frHtml);
        $this->assertStringNotContainsString('__contextArgs', $enHtml.$frHtml);

        // Le sélecteur de langue mène à la traduction.
        $this->assertStringContainsString("href=\"/en/blog/{$en}\" hreflang=\"en\"", $frHtml);
        $this->assertStringContainsString("href=\"/blog/{$fr}\" hreflang=\"fr\"", $enHtml);

        // Liens internes de la version anglaise : pages /en/… et articles anglais.
        $this->assertStringContainsString('href="/en/tools/ssl-certificate-checker"', $enHtml);
        $this->assertDoesNotMatchRegularExpression('#href="(https?://[^/"]+)?/(outils|realisations|services/creation-|services/developpement-)#', $enHtml, 'FR slug on an EN page');
        $this->assertStringContainsString('href="/outils/verificateur-certificat-ssl"', $frHtml);
        $telemedicine = $this->get('/en/blog/telemedicine-website-for-clinics-what-to-include')->assertOk()->getContent();
        $this->assertStringContainsString("href=\"/en/blog/{$en}\"", $telemedicine);

        // Mauvaise langue : 301 vers la bonne URL.
        $this->get("/en/blog/{$fr}")->assertStatus(301)->assertRedirect($this->base()."/en/blog/{$en}");
        $this->get("/blog/{$en}")->assertStatus(301)->assertRedirect($this->base()."/en/blog/{$en}");
        $this->get('/blog/vet-morocco-tour-companies')->assertStatus(301)->assertRedirect($this->base().'/en/blog/vet-morocco-tour-companies');
        $this->get('/en/blog/vet-morocco-tour-companies')->assertOk();
        $this->get('/blog/comment-verifier-une-agence-de-circuits-au-maroc')->assertOk();
    }

    public function test_index_and_sitemap_are_split_by_language(): void
    {
        $this->seedBlog();
        $this->runDataMigration();

        $frIndex = $this->get('/blog')->assertOk()->getContent();
        $enIndex = $this->get('/en/blog')->assertOk()->getContent();
        $this->assertStringContainsString('/blog/site-web-fintech-7-elements-qui-rassurent-un-visiteur', $frIndex);
        $this->assertStringNotContainsString('fintech-website-7-elements-that-reassure-visitors', $frIndex);
        $this->assertStringContainsString('/en/blog/fintech-website-7-elements-that-reassure-visitors', $enIndex);
        $this->assertStringNotContainsString('site-web-fintech-7-elements-qui-rassurent-un-visiteur', $enIndex);
        $this->assertStringContainsString('/en/blog/vet-morocco-tour-companies', $enIndex);

        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($xml));
        foreach (self::PAIRS as $fr => $en) {
            $this->assertStringContainsString("<loc>{$this->base()}/blog/{$fr}</loc>", $xml);
            $this->assertStringContainsString("<loc>{$this->base()}/en/blog/{$en}</loc>", $xml);
        }
        $this->assertStringContainsString('hreflang="en" href="'.$this->base().'/en/blog/vet-morocco-tour-companies"', $xml);
        $this->assertStringContainsString('hreflang="fr" href="'.$this->base().'/blog/comment-verifier-une-agence-de-circuits-au-maroc"', $xml);
        $this->assertStringNotContainsString('<loc>'.$this->base().'/blog/vet-morocco-tour-companies</loc>', $xml);
    }

    public function test_admin_links_and_unlinks_a_translation(): void
    {
        $admin = User::factory()->create(['is_super_admin' => true]);
        $category = Category::create(['name' => 'Test', 'slug' => 'test']);
        $fr = BlogPost::create(['title' => 'Article FR', 'slug' => 'article-fr', 'content' => '<p>FR</p>', 'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay()]);

        $this->actingAs($admin)->post('/admin/blog', [
            'title' => 'English article', 'slug' => 'english-article', 'content' => '<p>EN</p>',
            'category_id' => $category->id, 'status' => 'published', 'language' => 'en', 'translation_of' => $fr->id,
        ])->assertRedirect();

        $en = BlogPost::where('slug', 'english-article')->firstOrFail();
        $this->assertNotNull($en->translation_group);
        $this->assertSame($en->translation_group, $fr->fresh()->translation_group);
        $this->assertSame(['en'], $fr->fresh()->publishedTranslations()->keys()->all());

        $payload = ['title' => $en->title, 'slug' => $en->slug, 'content' => '<p>EN</p>', 'category_id' => $category->id, 'status' => 'published', 'language' => 'en'];

        // Formulaire sans le champ : lien conservé. Champ vide : lien retiré.
        $this->actingAs($admin)->put("/admin/blog/{$en->id}", $payload)->assertRedirect();
        $this->assertNotNull($en->fresh()->translation_group);
        $this->actingAs($admin)->put("/admin/blog/{$en->id}", $payload + ['translation_of' => ''])->assertRedirect();
        $this->assertNull($en->fresh()->translation_group);

        // Un article ne peut pas être sa propre traduction.
        $this->actingAs($admin)->put("/admin/blog/{$en->id}", $payload + ['translation_of' => $en->id])->assertSessionHasErrors('translation_of');
    }
}
