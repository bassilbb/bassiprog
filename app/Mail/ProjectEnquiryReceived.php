<?php

namespace App\Mail;

use App\Models\ContactEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New BASSIPROG project enquiry',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.project-enquiry',
            with: ['enquiry' => $this->enquiry],
        );
    }
}
