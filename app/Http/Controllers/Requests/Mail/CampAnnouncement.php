<?php

namespace App\Mail;

use App\Models\Camp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to approved donors in the camp's city when a new upcoming camp is created. */
class CampAnnouncement extends Mailable
{
    public function __construct(public Camp $camp) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Blood donation camp near you: ' . $this->camp->camp_name);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.camp-announcement');
    }
}
