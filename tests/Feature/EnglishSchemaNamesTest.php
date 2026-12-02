<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** English schema names and breadcrumb leaves use the page name, not the whole title with its tagline. */
class EnglishSchemaNamesTest extends TestCase
{
    // EN pages list English blog posts (related articles) since December 2026.
    use RefreshDatabase;

    public function test_english_service_and_tool_schema_names_drop_the_tagline(): void
    {
        $cases = [
            '/en/services/saas-platform-development' => '"name":"SaaS Development Company"',
            '/en/tools/broken-link-checker' => '"name":"Free Broken Link Checker"',
            '/en/tools/keyword-density-analyzer' => '"name":"Free Keyword Density Checker"',
        ];

        foreach ($cases as $url => $expected) {
            $this->get($url)->assertOk()->assertSee($expected, false);
        }
    }
}
