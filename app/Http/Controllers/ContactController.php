<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageReceived;
use App\Models\AnalyticsSession;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Persist first so the enquiry is never lost, even if mail fails later.
        try {
            $contactMessage = ContactMessage::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'company' => $data['company'] ?? null,
                'budget' => $data['budget'] ?? null,
                'inquiry_type' => $data['inquiryType'] ?? null,
                'message' => $data['message'],
                'source' => 'contact-form',
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                // Journey link (hidden inputs injected by public/js/analytics.js).
                'visitor_id' => AnalyticsSession::isValidId($request->input('cs_vid')) ? $request->input('cs_vid') : null,
                'analytics_session_id' => AnalyticsSession::isValidId($request->input('cs_sid')) ? $request->input('cs_sid') : null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Contact message could not be stored: '.$e->getMessage());

            return back()
                ->withInput($request->except('message'))
                ->with('contact_error', __('Une erreur est survenue. Veuillez réessayer.'));
        }

        // The next page view reports the lead to GA4 / GTM / Pixel (partials/tracking-tags).
        $request->session()->flash('cs_lead', 'contact');

        // Best-effort: stamp the lead on its analytics session (funnel view).
        try {
            AnalyticsSession::attachLead($request->input('cs_sid'), $request->input('cs_vid'), 'contact', $contactMessage->id, '/contact');
        } catch (\Throwable $e) {
            Log::warning('Contact message #'.$contactMessage->id.' could not be linked to its analytics session: '.$e->getMessage());
        }

        // Mail notifications are best-effort — the DB record above is the
        // source of truth, so a mail failure here must not lose the enquiry
        // or block the visitor's success response.
        try {
            Mail::to(config('mail.from.address'))->locale(config('localization.default', 'fr'))->send(new ContactMessageReceived($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Contact message #'.$contactMessage->id.' stored but notification email failed: '.$e->getMessage());
        }

        try {
            Mail::to($contactMessage->email)->locale(app()->getLocale())->send(new ContactMessageConfirmation($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Contact message #'.$contactMessage->id.' confirmation email to sender failed: '.$e->getMessage());
        }

        return back()->with('contact_success', __('Merci ! Votre message a bien été envoyé. Nous vous répondrons rapidement.'));
    }
}
