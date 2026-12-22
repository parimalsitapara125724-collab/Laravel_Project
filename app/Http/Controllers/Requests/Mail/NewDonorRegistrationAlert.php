<?php

namespace App\Mail;

use App\Models\Donor;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to the admin when someone registers on the public page. */
class NewDonorRegistrationAlert extends Mailable
{
    public function __construct(public Donor $donor) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New donor registration waiting for approval');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.donor-alert');
    }
}
