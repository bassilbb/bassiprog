<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use App\Mail\ProjectEnquiryReceived;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => [
                'nullable',
                Rule::in([
                    'Software Development',
                    'Web Design & Development',
                    'Mobile Application Development',
                    'Web Application Development',
                    'UI/UX & Product Design',
                    'Business Process Automation',
                    'Technology Consulting',
                    'Other',
                ]),
            ],
            'budget' => ['nullable', 'string', 'max:100'],
            'timeline' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:5000'],
            'company_website' => ['nullable', 'prohibited'],
        ]);

        unset($validated['company_website']);
        $enquiry = ContactEnquiry::create($validated);
        $notificationRecipient = config('company.enquiry_notification_email');

        if (! $notificationRecipient) {
            Log::warning('Contact enquiry saved without an email notification recipient.', [
                'enquiry_id' => $enquiry->id,
            ]);

            return to_route('contact')->with('success', 'Your enquiry was received and saved for review.');
        }

        try {
            Mail::to($notificationRecipient)->send(new ProjectEnquiryReceived($enquiry));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return to_route('contact')->with('warning', 'Your enquiry was saved, but its email notification could not be sent. It is available in the admin dashboard.');
        }

        return to_route('contact')->with('success', 'Thank you. Your enquiry has been received.');
    }
}
