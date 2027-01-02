<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Chaque article est signé « CodeSommet » : signature visible, JSON-LD et base. */
class BlogAuthorTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(string $language, string $slug): BlogPost
    {
        $category = Category::firstOrCreate(['slug' => 'test'], ['name' => 'Test']);

        return BlogPost::create([
            'title' => 'Article '.$slug, 'slug' => $slug, 'excerpt' => 'Extrait', 'content' => '<p>Contenu</p>',
            'author' => 'Jean Martin', 'language' => $language, 'category_id' => $category->id,
            'status' => 'published', 'published_at' => now()->subDay(),
        ]);
    }

    private function storeLegacyAuthor(BlogPost $post): void
    {
        DB::table('blog_posts')->where('id', $post->id)->update(['author' => 'Jean Martin']);
    }

    private function blogPosting(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.+?)</script>#s', $html, $m);
        foreach ($m[1] as $json) {
            $data = json_decode(trim($json), true, 512, JSON_THROW_ON_ERROR);
            if (($data['@type'] ?? null) === 'BlogPosting') {
                return $data;
            }
        }
        $this->fail('BlogPosting JSON-LD missing');
    }

    public function test_model_always_stores_the_brand_author(): void
    {
        $post = $this->makePost('fr', 'article-fr');

        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'author' => 'CodeSommet']);
    }

    public function test_pages_never_show_a_stored_legacy_author(): void
    {
        foreach (['fr' => '/blog', 'en' => '/en/blog'] as $language => $index) {
            $post = $this->makePost($language, 'article-'.$language);
            $this->storeLegacyAuthor($post);

            $html = $this->get($index.'/'.$post->slug)->assertOk()->getContent();
            $this->assertStringNotContainsString('Jean Martin', $html);
            $schema = $this->blogPosting($html);
            $this->assertSame('Organization', $schema['author']['@type']);
            $this->assertSame('CodeSommet', $schema['author']['name']);
            $this->assertSame(rtrim(config('app.url'), '/').$index.'/'.$post->slug, $schema['url']);

            $this->get($index)->assertOk()->assertSee($post->title)->assertDontSee('Jean Martin');
        }
    }

    public function test_admin_form_cannot_change_the_author(): void
    {
        $post = $this->makePost('fr', 'article-fr');
        $admin = User::factory()->create(['is_super_admin' => true]);

        $this->actingAs($admin)->put('/admin/blog/'.$post->id, [
            'title' => 'Article modifié', 'content' => '<p>Contenu</p>', 'category_id' => $post->category_id,
            'status' => 'published', 'author' => 'Jean Martin',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('blog_posts', ['id' => $post->id, 'title' => 'Article modifié', 'author' => 'CodeSommet']);
        $this->actingAs($admin)->get('/admin/blog/'.$post->id.'/edit')->assertOk()->assertDontSee('name="author"', false);
    }

    public function test_migration_rewrites_existing_authors_only(): void
    {
        $post = $this->makePost('fr', 'article-fr');
        $this->storeLegacyAuthor($post);
        $updatedAt = DB::table('blog_posts')->where('id', $post->id)->value('updated_at');

        $migration = require database_path('migrations/2027_01_02_000001_set_blog_posts_author_to_codesommet.php');
        $migration->up();

        $row = DB::table('blog_posts')->where('id', $post->id)->first();
        $this->assertSame('CodeSommet', $row->author);
        $this->assertSame($updatedAt, $row->updated_at);
    }
}
