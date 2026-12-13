<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The published English-only service pages (custom software development, website redesign)
 * are always routed, indexable, self-canonical, listed in the sitemap, and have no French URL.
 * They do not depend on EN_DRAFT_PAGES.
 */
class EnOnlyServicePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_en_only_pages_are_published_and_indexable(): void
    {
        $this->assertFalse(config('pages.en_draft_enabled'));
        $this->assertNotEmpty(config('pages.en_only_services'));

        foreach (config('pages.en_only_services') as $slug) {
            $this->get("/en/services/{$slug}")
                ->assertOk()
                ->assertSee('<html lang="en"', false)
                ->assertDontSee('noindex', false)
                ->assertSee('<link rel="canonical" href="'.url("/en/services/{$slug}").'"', false);
        }
    }

    public function test_en_only_pages_have_no_french_url(): void
    {
        foreach (config('pages.en_only_services') as $slug) {
            $this->get("/services/{$slug}")->assertNotFound();
        }
    }

    public function test_en_only_pages_are_in_the_sitemap_once(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        foreach (config('pages.en_only_services') as $slug) {
            $this->assertSame(1, substr_count($xml, "/en/services/{$slug}</loc>"), $slug);
        }
    }

    public function test_en_only_and_draft_lists_do_not_overlap(): void
    {
        $this->assertSame([], array_values(array_intersect(
            config('pages.en_only_services'),
            config('pages.en_draft_services')
        )));
    }
}
