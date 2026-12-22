<?php

namespace App\Mail;

use App\Models\BloodRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to the person who asked for blood (if they gave an email address). */
class BloodRequestReceived extends Mailable
{
    public function __construct(public BloodRequest $bloodRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your blood request ' . $this->bloodRequest->request_code);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.blood-request-received');
    }
}
