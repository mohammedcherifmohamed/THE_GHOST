<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Max Mustermann',
            'firma' => 'Klinikum Beispiel GmbH',
            'mail' => 'max@beispiel.de',
            'tel' => '+49 221 67058002',
            'msg' => 'Wir suchen fünf examinierte Pflegefachkräfte ab dem nächsten Quartal.',
        ], $overrides);
    }

    public function test_contact_pages_render_post_form_with_csrf_and_honeypot(): void
    {
        foreach (['/kontakt', '/unternehmen'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('action="'.route('contact.send').'"', false);
            $response->assertSee('name="_token"', false);
            $response->assertSee('name="hp_contact_note"', false);
            $response->assertDontSee('name="privacy"', false);
            $response->assertDontSee('type="checkbox"', false);
        }
    }

    public function test_valid_json_submission_sends_email_with_reply_to(): void
    {
        Mail::fake();
        Config::set('mail.contact_to.address', 'recipient@example.com');
        Config::set('mail.contact_to.name', 'MI Recruiting');

        $response = $this->postJson(route('contact.send'), $this->validPayload());

        $response->assertOk()
            ->assertJson([
                'message' => __('site.layout.form_strings.success_sent'),
                'redirect' => route('contact.sent'),
            ]);

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            return $mail->hasTo('recipient@example.com')
                && $mail->hasReplyTo('max@beispiel.de', 'Max Mustermann')
                && $mail->inquiry['company'] === 'Klinikum Beispiel GmbH';
        });
    }

    public function test_valid_standard_post_redirects_to_confirmation_page(): void
    {
        Mail::fake();

        $response = $this->from('/kontakt')->post(route('contact.send'), $this->validPayload([
            'firma' => '',
        ]));

        $response->assertRedirect(route('contact.sent'));
        $response->assertSessionHas('contact_success', __('site.layout.form_strings.success_sent'));

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail): bool {
            return $mail->inquiry['company'] === null;
        });
    }

    public function test_confirmation_page_renders_thank_you_message_and_home_cta(): void
    {
        $response = $this->get(route('contact.sent'));

        $response->assertOk();
        $response->assertSee(__('site.kontakt_danke.hero.title'));
        $response->assertSee(__('site.kontakt_danke.card.cta_home'));
        $response->assertSee('href="'.route('home').'"', false);

        $frenchResponse = $this->withSession(['locale' => 'fr'])->get(route('contact.sent'));
        $frenchResponse->assertOk();
        $frenchResponse->assertSee('Merci pour votre message !');
        $frenchResponse->assertSee('Retour à l’accueil');
    }

    public function test_validation_rejects_invalid_payload_without_sending_mail(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.send'), [
            'name' => 'A',
            'mail' => 'not-an-email',
            'tel' => 'abc',
            'msg' => 'kurz',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'mail', 'tel', 'msg']);

        Mail::assertNothingSent();
    }

    public function test_honeypot_submission_is_silently_ignored_without_sending_mail(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.send'), $this->validPayload([
            'hp_contact_note' => 'https://spam.example.com',
        ]));

        $response->assertOk();
        Mail::assertNothingSent();
    }

    public function test_mailable_escapes_html_and_sanitizes_header_injection(): void
    {
        $mailable = new ContactInquiryMail([
            'name' => "Max\r\nBcc: evil@example.com",
            'company' => "Care & Cure\r\nCc: attacker@example.com",
            'email' => 'max@beispiel.de',
            'phone' => '+49 221 67058002',
            'message' => '<script>alert("xss")</script> Anfrage',
        ]);

        $envelope = $mailable->envelope();

        $this->assertStringNotContainsString("\r", $envelope->subject);
        $this->assertStringNotContainsString("\n", $envelope->subject);
        $this->assertStringNotContainsString("\r", $envelope->replyTo[0]->name ?? '');
        $this->assertStringNotContainsString("\n", $envelope->replyTo[0]->name ?? '');

        $mailable->assertDontSeeInHtml('<script>', false);
        $mailable->assertSeeInHtml('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
        $mailable->assertSeeInText('Care & Cure');
    }

    public function test_rate_limiter_blocks_excessive_contact_submissions(): void
    {
        Mail::fake();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('contact.send'), $this->validPayload())->assertOk();
        }

        $this->postJson(route('contact.send'), $this->validPayload())->assertTooManyRequests();

        Mail::assertSentCount(5);
    }

    public function test_transport_failure_returns_generic_error_without_leaking_details(): void
    {
        Exceptions::fake();

        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new RuntimeException('SMTP auth failed: secret-password'));

        $response = $this->postJson(route('contact.send'), $this->validPayload());

        $response->assertStatus(500)
            ->assertJson([
                'message' => __('site.layout.form_strings.error_send'),
            ]);
        $this->assertStringNotContainsString('secret-password', $response->getContent());
    }

    public function test_french_locale_returns_french_messages(): void
    {
        Mail::fake();

        $response = $this->withSession(['locale' => 'fr'])
            ->postJson(route('contact.send'), $this->validPayload());

        $response->assertOk()
            ->assertJson([
                'message' => 'Merci ! Votre demande a bien été envoyée. Nous vous répondrons dans les plus brefs délais.',
            ]);
    }
}
