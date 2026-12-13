<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The homepage FAQPage schema mirrors the visible FAQ (home.faq_qN) in each language,
 * and the English homepage never falls back to a French question.
 */
class HomeFaqSchemaTest extends TestCase
{
    use RefreshDatabase;

    private function faqPage(string $html): ?array
    {
        preg_match_all('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $m);
        foreach ($m[1] as $json) {
            $data = json_decode($json, true);
            if (($data['@type'] ?? null) === 'FAQPage') {
                return $data;
            }
        }

        return null;
    }

    public function test_home_faq_schema_matches_visible_questions_in_both_languages(): void
    {
        foreach (['/' => 'fr', '/en' => 'en'] as $path => $locale) {
            $html = $this->get($path)->assertOk()->getContent();
            $faq = $this->faqPage($html);
            $this->assertNotNull($faq, "No FAQPage on {$path}");

            preg_match_all('#<summary[^>]*>(.*?)</summary>#s', $html, $s);
            $this->assertCount(count($s[1]), $faq['mainEntity'], $path);

            for ($i = 1; \Illuminate\Support\Facades\Lang::has("home.faq_q{$i}", 'fr', false); $i++) {
                $this->assertTrue(
                    \Illuminate\Support\Facades\Lang::has("home.faq_q{$i}", $locale, false),
                    "home.faq_q{$i} missing in {$locale}: the page would fall back to French"
                );
            }
        }
    }
}
