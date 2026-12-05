<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  array{name: string, company: ?string, email: string, phone: string, message: string}  $inquiry
     */
    public function __construct(
        public readonly array $inquiry,
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjectTarget = $this->inquiry['company'] ?? $this->inquiry['name'];
        $safeTarget = Str::limit($this->sanitizeHeaderValue($subjectTarget), 80, '');

        return new Envelope(
            replyTo: [
                new Address(
                    $this->sanitizeHeaderValue($this->inquiry['email']),
                    $this->sanitizeHeaderValue($this->inquiry['name']),
                ),
            ],
            subject: __('site.layout.form_strings.mail_subject_prefix').$safeTarget,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry',
            text: 'emails.contact-inquiry-text',
            with: [
                'inquiry' => $this->inquiry,
            ],
        );
    }

    /**
     * Strip CR/LF and control characters to prevent email header injection.
     */
    private function sanitizeHeaderValue(string $value): string
    {
        $cleaned = preg_replace('/[\r\n\x00-\x1F\x7F]+/u', ' ', $value) ?? '';

        return trim($cleaned);
    }
}
