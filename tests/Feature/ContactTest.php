<?php

namespace Tests\Feature;

use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('contact');
    }

    public function test_valid_submission_is_stored_and_sends_notification_and_confirmation(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Marie Dupont',
            'email' => 'marie@example.com',
            'message' => 'Bonjour, je souhaite un devis.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'marie@example.com',
        ]);

        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo(config('mail.from.address')));
        Mail::assertSent(ContactMessageConfirmation::class, fn ($mail) => $mail->hasTo('marie@example.com'));
    }

    /**
     * « Taille du projet » is optional: absent or left on the placeholder, the
     * form goes through and the notification simply has no budget row.
     *
     * @dataProvider emptyProjectSizes
     */
    public function test_project_size_is_optional(array $size): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Marie Dupont',
            'email' => 'marie@example.com',
            'inquiryType' => 'website',
            'message' => 'Bonjour, je souhaite un devis.',
        ] + $size)->assertSessionHasNoErrors()->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'marie@example.com', 'budget' => null]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
            $html = $mail->render();

            return str_contains($html, 'website') && ! str_contains($html, 'Budget');
        });
    }

    public static function emptyProjectSizes(): array
    {
        return ['absent' => [[]], 'empty' => [['budget' => '']]];
    }

    public function test_unknown_project_size_is_rejected(): void
    {
        $this->post('/contact', [
            'name' => 'Marie Dupont',
            'email' => 'marie@example.com',
            'budget' => 'gigantic',
            'message' => 'Bonjour, je souhaite un devis.',
        ])->assertSessionHasErrors('budget');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_page_marks_project_size_optional_and_localizes_whatsapp_text(): void
    {
        foreach (['/contact' => ['(Optionnel)', 'Bonjour CodeSommet'], '/en/contact' => ['(Optional)', 'Hi CodeSommet']] as $url => [$optional, $greeting]) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, $optional), $url);
            $this->assertMatchesRegularExpression('/<select\s[^>]*name="budget"(?![^>]*required)[^>]*>/', $html, $url);
            $this->assertStringContainsString('text='.rawurlencode($greeting), $html, $url);
            $this->assertStringNotContainsString('text='.rawurlencode($greeting === 'Hi CodeSommet' ? 'Bonjour CodeSommet' : 'Hi CodeSommet'), $html, $url);
        }
    }

    public function test_missing_required_fields_return_422(): void
    {
        $this->post('/contact', ['email' => 'bad'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_honeypot_is_rejected(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'spam',
            'website' => 'filled',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_rate_limit_applies(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', ['name' => 'Jean', 'email' => 'jean@example.com', 'message' => 'Hello']);
        }

        $this->post('/contact', ['name' => 'Jean', 'email' => 'jean@example.com', 'message' => 'Hello'])
            ->assertStatus(429);
    }
}
