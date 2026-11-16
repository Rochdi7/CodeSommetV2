<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The English landing pages awaiting owner review must stay unreachable and out of the
 * sitemap unless EN_DRAFT_PAGES=true, and must never get a French URL.
 */
class EnDraftServicePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_pages_return_404_when_the_flag_is_off(): void
    {
        $this->assertFalse(config('pages.en_draft_enabled'));

        foreach (config('pages.en_draft_services') as $slug) {
            $this->get("/en/services/{$slug}")->assertNotFound();
            $this->get("/services/{$slug}")->assertNotFound();
        }
    }

    public function test_draft_pages_are_not_in_the_sitemap(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        foreach (config('pages.en_draft_services') as $slug) {
            $this->assertStringNotContainsString($slug, $xml);
        }
    }
}
