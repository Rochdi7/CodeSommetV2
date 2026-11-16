<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * With EN_DRAFT_PAGES=true the drafts render in English only, stay noindex and stay out of the sitemap.
 * The route whitelist is read when routes load, so the flag has to be set before the app boots.
 */
class EnDraftServicePagesEnabledTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        putenv('EN_DRAFT_PAGES=true');
        $_ENV['EN_DRAFT_PAGES'] = 'true';
        $_SERVER['EN_DRAFT_PAGES'] = 'true';

        return parent::createApplication();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        putenv('EN_DRAFT_PAGES');
        unset($_ENV['EN_DRAFT_PAGES'], $_SERVER['EN_DRAFT_PAGES']);
    }

    public function test_drafts_render_in_english_and_are_noindex(): void
    {
        $this->assertTrue(config('pages.en_draft_enabled'));

        foreach (config('pages.en_draft_services') as $slug) {
            $this->get("/en/services/{$slug}")
                ->assertOk()
                ->assertSee('<html lang="en"', false)
                ->assertSee('<meta name="robots" content="noindex, follow"', false)
                ->assertDontSee('<link rel="alternate" hreflang', false);
        }
    }

    public function test_drafts_have_no_french_url_even_when_enabled(): void
    {
        foreach (config('pages.en_draft_services') as $slug) {
            $this->get("/services/{$slug}")->assertNotFound();
        }
    }

    public function test_drafts_stay_out_of_the_sitemap_when_enabled(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        foreach (config('pages.en_draft_services') as $slug) {
            $this->assertStringNotContainsString($slug, $xml);
        }
    }
}
