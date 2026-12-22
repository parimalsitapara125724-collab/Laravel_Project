<?php

namespace App\Mail;

use App\Models\BloodRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to the admin when a blood request arrives from the public form. */
class NewBloodRequestAlert extends Mailable
{
    public function __construct(public BloodRequest $bloodRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New blood request: ' . $this->bloodRequest->blood_group . ' (' . $this->bloodRequest->urgency . ')');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.blood-request-alert');
    }
}
