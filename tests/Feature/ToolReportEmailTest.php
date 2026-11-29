<?php

namespace Tests\Feature;

use App\Mail\ToolReportMail;
use App\Mail\ToolReportReceived;
use App\Models\ToolReportRequest;
use App\Services\ToolReports\ToolReportStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * « Recevez ce rapport par e-mail » : le résultat réel est mis en cache au
 * scan (RememberToolReport), l'e-mail n'en contient que ce résumé.
 */
class ToolReportEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        RateLimiter::clear('tools-api');
        WebsiteAnalyzerPilotTest::fakeSite();
        Mail::fake();
    }

    private function scan(): void
    {
        $this->postJson('/api/tools/website-analyzer', ['url' => WebsiteAnalyzerPilotTest::URL])->assertOk();
    }

    public function test_scan_caches_a_server_side_summary(): void
    {
        $this->scan();

        $summary = ToolReportStore::get('127.0.0.1', 'website-analyzer');
        $this->assertNotNull($summary);
        $this->assertSame('https://8.8.8.8/', $summary['url']);
        $this->assertIsInt($summary['score']);
        $this->assertCount(10, $summary['items']);
        $this->assertSame('Chargement rapide', $summary['items'][0]['title'], 'analyzer keeps the on-screen order');
    }

    public function test_report_is_emailed_and_stored_as_a_lead(): void
    {
        $this->scan();

        $this->postJson('/tools/report-email', [
            'email' => 'Client@Example.com',
            'slug' => 'website-analyzer',
            'url' => 'https://8.8.8.8/',
        ])->assertOk()->assertJson(['success' => true]);

        $lead = ToolReportRequest::sole();
        $this->assertSame('client@example.com', $lead->email);
        $this->assertSame('https://8.8.8.8/', $lead->target_url);
        $this->assertNotNull($lead->emailed_at);

        Mail::assertSent(ToolReportMail::class, fn ($m) => $m->hasTo('client@example.com'));
        Mail::assertSent(ToolReportReceived::class);
    }

    public function test_optional_whatsapp_number_is_stored_with_the_lead(): void
    {
        $this->scan();

        $this->postJson('/tools/report-email', [
            'email' => 'lead@example.com',
            'phone' => ' +212  600 000 000 ',
            'slug' => 'website-analyzer',
            'url' => 'https://8.8.8.8/',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertSame('+212 600 000 000', ToolReportRequest::sole()->phone);
        Mail::assertSent(ToolReportReceived::class, fn ($m) => str_contains($m->render(), '+212 600 000 000'));
    }

    public function test_pdf_is_attached_downloadable_by_signed_link_and_requester_subscribed(): void
    {
        $this->scan();

        $res = $this->postJson('/tools/report-email', [
            'email' => 'pdf@example.com',
            'slug' => 'website-analyzer',
            'url' => 'https://8.8.8.8/',
        ])->assertOk()->assertJson(['success' => true, 'mailed' => true]);

        // Auto-sent e-mail carries the PDF.
        Mail::assertSent(ToolReportMail::class, function (ToolReportMail $m) {
            $att = $m->attachments();
            return count($att) === 1 && str_ends_with($att[0]->as, '.pdf');
        });

        // Signed download link works; the bare URL does not.
        $url = $res->json('pdf_url');
        $this->assertNotEmpty($url);
        $pdf = $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->get(strtok($url, '?'))->assertForbidden();

        // Requesting the report subscribes the address (notice shown on the form).
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'pdf@example.com', 'source' => 'tool-report:website-analyzer']);
    }

    public function test_pdf_link_still_given_when_mail_fails(): void
    {
        $this->scan();
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));

        $this->postJson('/tools/report-email', ['email' => 'down@example.com', 'slug' => 'website-analyzer'])
            ->assertOk()
            ->assertJson(['success' => true, 'mailed' => false])
            ->assertJsonStructure(['pdf_url']);
        $this->assertSame(1, ToolReportRequest::count());
    }

    public function test_invalid_whatsapp_number_is_rejected(): void
    {
        $this->scan();

        $this->postJson('/tools/report-email', [
            'email' => 'lead@example.com',
            'phone' => 'https://spam.example',
            'slug' => 'website-analyzer',
        ])->assertStatus(422);

        $this->assertSame(0, ToolReportRequest::count());
    }

    public function test_email_renders_the_report(): void
    {
        $this->scan();
        $this->postJson('/tools/report-email', ['email' => 'a@example.com', 'slug' => 'website-analyzer'])->assertOk();

        $html = (new ToolReportMail(ToolReportRequest::sole()))->render();
        $this->assertStringContainsString('Les pages clés', $html);
        $this->assertStringContainsString('Corriger avec un expert sur WhatsApp', $html);
        $this->assertStringContainsString('api.whatsapp.com/send?phone=212632582096', $html);
    }

    public function test_no_scan_means_no_email(): void
    {
        $this->postJson('/tools/report-email', ['email' => 'a@example.com', 'slug' => 'website-analyzer'])
            ->assertStatus(422);

        Mail::assertNothingSent();
        $this->assertSame(0, ToolReportRequest::count());
    }

    public function test_mismatched_site_is_refused(): void
    {
        $this->scan();

        $this->postJson('/tools/report-email', ['email' => 'a@example.com', 'slug' => 'website-analyzer', 'url' => 'https://evil.example/'])
            ->assertStatus(422);
        Mail::assertNothingSent();
    }

    public function test_honeypot_is_rejected(): void
    {
        $this->scan();

        $this->postJson('/tools/report-email', ['email' => 'a@example.com', 'slug' => 'website-analyzer', 'website' => 'spam'])
            ->assertStatus(422);
        Mail::assertNothingSent();
    }

    public function test_same_request_is_sent_once(): void
    {
        $this->scan();
        $body = ['email' => 'a@example.com', 'slug' => 'website-analyzer'];

        $this->postJson('/tools/report-email', $body)->assertOk();
        $this->postJson('/tools/report-email', $body)->assertOk();

        $this->assertSame(1, ToolReportRequest::count());
        Mail::assertSent(ToolReportMail::class, 1);
    }
}
