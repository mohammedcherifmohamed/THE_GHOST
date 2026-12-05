<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactInquiryMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Validate and send a contact form inquiry via email.
     */
    public function __invoke(ContactFormRequest $request): JsonResponse|RedirectResponse
    {
        if ($request->isHoneypotFilled()) {
            Log::warning('Contact form submission blocked by honeypot.', [
                'ip' => $request->ip(),
            ]);

            return $this->successResponse($request);
        }

        $recipientAddress = (string) config('mail.contact_to.address');
        $recipientName = (string) config('mail.contact_to.name', config('app.name'));

        try {
            Mail::to(new Address($recipientAddress, $recipientName))
                ->send(new ContactInquiryMail($request->contactPayload()));
        } catch (Throwable $exception) {
            report($exception);

            return $this->failureResponse($request);
        }

        Log::info('Contact inquiry email sent.', [
            'to' => $recipientAddress,
        ]);

        return $this->successResponse($request);
    }

    /**
     * Build a localized success response for JSON or standard form submissions.
     */
    private function successResponse(ContactFormRequest $request): JsonResponse|RedirectResponse
    {
        $message = __('site.layout.form_strings.success_sent');
        $redirectUrl = route('contact.sent');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect()->to($redirectUrl)->with('contact_success', $message);
    }

    /**
     * Build a generic localized error response without exposing transport internals.
     */
    private function failureResponse(ContactFormRequest $request): JsonResponse|RedirectResponse
    {
        $message = __('site.layout.form_strings.error_send');

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 500);
        }

        return redirect()
            ->back()
            ->withInput($request->except('hp_contact_note'))
            ->with('contact_error', $message);
    }
}
