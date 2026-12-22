<?php

namespace App\Mail;

use App\Models\Donor;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to a person who registered on the public page. */
class DonorRegistrationReceived extends Mailable
{
    public function __construct(public Donor $donor) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We received your blood donor registration');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.donor-received');
    }
}
