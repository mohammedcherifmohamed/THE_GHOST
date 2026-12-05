<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare and normalize incoming contact fields before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitizeSingleLine($this->input('name')),
            'firma' => $this->sanitizeNullableSingleLine($this->input('firma')),
            'mail' => $this->sanitizeSingleLine($this->input('mail')),
            'tel' => $this->sanitizeSingleLine($this->input('tel')),
            'msg' => $this->sanitizeMultiline($this->input('msg')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'firma' => ['nullable', 'string', 'max:120'],
            'mail' => ['required', 'string', 'email:rfc', 'max:254'],
            'tel' => ['required', 'string', 'min:5', 'max:40', 'regex:/^[+\d\s().\/-]+$/'],
            'msg' => ['required', 'string', 'min:10', 'max:5000'],
            'hp_contact_note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom localized validation messages for the contact form.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('site.layout.form_strings.validation.name_required'),
            'name.min' => __('site.layout.form_strings.validation.name_min'),
            'name.max' => __('site.layout.form_strings.validation.max_length'),
            'firma.max' => __('site.layout.form_strings.validation.max_length'),
            'mail.required' => __('site.layout.form_strings.validation.email_required'),
            'mail.email' => __('site.layout.form_strings.validation.email_invalid'),
            'mail.max' => __('site.layout.form_strings.validation.max_length'),
            'tel.required' => __('site.layout.form_strings.validation.phone_required'),
            'tel.min' => __('site.layout.form_strings.validation.phone_invalid'),
            'tel.max' => __('site.layout.form_strings.validation.phone_invalid'),
            'tel.regex' => __('site.layout.form_strings.validation.phone_invalid'),
            'msg.required' => __('site.layout.form_strings.validation.message_required'),
            'msg.min' => __('site.layout.form_strings.validation.message_min'),
            'msg.max' => __('site.layout.form_strings.validation.message_max'),
        ];
    }

    /**
     * Determine whether the hidden anti-spam honeypot field was filled.
     */
    public function isHoneypotFilled(): bool
    {
        return filled($this->input('hp_contact_note'));
    }

    /**
     * Return the validated and normalized inquiry payload.
     *
     * @return array{name: string, company: ?string, email: string, phone: string, message: string}
     */
    public function contactPayload(): array
    {
        $validated = $this->safe()->only(['name', 'firma', 'mail', 'tel', 'msg']);

        return [
            'name' => (string) $validated['name'],
            'company' => isset($validated['firma']) && $validated['firma'] !== '' ? (string) $validated['firma'] : null,
            'email' => (string) $validated['mail'],
            'phone' => (string) $validated['tel'],
            'message' => (string) $validated['msg'],
        ];
    }

    /**
     * Strip line breaks and ASCII control characters from single-line inputs.
     */
    private function sanitizeSingleLine(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $cleaned = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value) ?? '';

        return trim($cleaned);
    }

    /**
     * Sanitize an optional single-line input, returning null when empty.
     */
    private function sanitizeNullableSingleLine(mixed $value): ?string
    {
        $cleaned = $this->sanitizeSingleLine($value);

        return $cleaned === '' ? null : $cleaned;
    }

    /**
     * Normalize line endings and strip unsafe control characters from message text.
     */
    private function sanitizeMultiline(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", $value);
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', $normalized) ?? '';

        return trim($cleaned);
    }
}
