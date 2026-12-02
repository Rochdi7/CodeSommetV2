<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\User;
use App\Support\SponsoredLinks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Réglages par article (admin) : langue réelle du contenu et liens sortants
 * rémunérés (rel="sponsored"), appliqués à l'affichage.
 */
class BlogPostLanguageAndSponsoredLinksTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $attrs = []): BlogPost
    {
        $category = Category::create(['name' => 'Test', 'slug' => 'test']);

        return BlogPost::create($attrs + [
            'title' => 'How to vet tour companies', 'slug' => 'english-post',
            'excerpt' => 'An English excerpt.',
            'content' => '<p>See <a href="https://www.partner-example.com/tours/">desert tours</a>, '
                .'<a href="https://partner-example.com/blog/" rel="noreferrer">guide</a>, '
                .'<a href="/our-work">our work</a> and <a href="https://codesommet.com/contact">contact</a>.</p>',
            'category_id' => $category->id, 'status' => 'published', 'published_at' => now()->subDay(),
        ]);
    }

    public function test_defaults_keep_existing_behaviour(): void
    {
        $post = $this->makePost(['slug' => 'article-fr']);
        $this->assertSame('fr', $post->fresh()->language);
        $this->assertFalse($post->fresh()->has_sponsored_links);

        $html = $this->get('/blog/article-fr')->assertOk()->getContent();
        $this->assertStringContainsString('"inLanguage":"fr"', $html);
        $this->assertStringContainsString('property="og:locale" content="fr_FR"', $html);
        $this->assertStringContainsString('<div class="blog-content">', $html);
        $this->assertStringNotContainsString('sponsored', $html);
    }

    public function test_english_post_is_marked_english_on_the_french_page(): void
    {
        $this->makePost(['language' => 'en']);

        $html = $this->get('/blog/english-post')->assertOk()->getContent();
        $this->assertStringContainsString('<html lang="fr"', $html);
        $this->assertStringContainsString('<div class="blog-content" lang="en">', $html);
        $this->assertMatchesRegularExpression('#<h1 lang="en"[^>]*>How to vet tour companies</h1>#', $html);
        $this->assertStringContainsString('"inLanguage":"en"', $html);
        $this->assertStringContainsString('property="og:locale" content="en_US"', $html);

        // Sous /en, l'interface est déjà anglaise : pas d'attribut redondant.
        $en = $this->get('/en/blog/english-post')->assertOk()->getContent();
        $this->assertStringContainsString('<div class="blog-content">', $en);
    }

    public function test_sponsored_post_marks_only_external_links(): void
    {
        $this->makePost(['has_sponsored_links' => true]);

        $html = $this->get('/blog/english-post')->assertOk()->getContent();
        $this->assertStringContainsString('<a href="https://www.partner-example.com/tours/" rel="sponsored noopener">', $html);
        $this->assertStringContainsString('<a href="https://partner-example.com/blog/" rel="noreferrer sponsored noopener">', $html);
        $this->assertStringNotContainsString('href="https://codesommet.com/contact" rel="sponsored', $html);
        $this->assertDoesNotMatchRegularExpression('#href="/(en/)?(our-work|realisations)"[^>]*sponsored#', $html);
    }

    public function test_helper_leaves_anchors_and_mailto_alone(): void
    {
        $out = SponsoredLinks::apply('<a href="#faq">x</a><a href="mailto:a@b.c">y</a><a href="//cdn.other.org/x">z</a>');
        $this->assertStringContainsString('<a href="#faq">x</a>', $out);
        $this->assertStringContainsString('<a href="mailto:a@b.c">y</a>', $out);
        $this->assertStringContainsString('<a href="//cdn.other.org/x" rel="sponsored noopener">z</a>', $out);
    }

    public function test_admin_saves_and_clears_the_new_fields(): void
    {
        $admin = User::factory()->create(['is_super_admin' => true]);
        $post = $this->makePost();
        $payload = [
            'title' => $post->title, 'slug' => $post->slug, 'content' => $post->content,
            'category_id' => $post->category_id, 'status' => 'published',
        ];

        $this->actingAs($admin)->put("/admin/blog/{$post->id}", $payload + ['language' => 'en', 'has_sponsored_links' => '1'])->assertRedirect();
        $this->assertSame('en', $post->fresh()->language);
        $this->assertTrue($post->fresh()->has_sponsored_links);

        // Case décochée (champ absent) => false ; langue invalide refusée.
        $this->actingAs($admin)->put("/admin/blog/{$post->id}", $payload + ['language' => 'en'])->assertRedirect();
        $this->assertFalse($post->fresh()->has_sponsored_links);
        $this->actingAs($admin)->put("/admin/blog/{$post->id}", $payload + ['language' => 'de'])->assertSessionHasErrors('language');
    }
}
