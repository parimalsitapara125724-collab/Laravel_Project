<?php

namespace App\Mail;

use App\Models\Donor;
use App\Models\EmergencyAlert;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent to matching donors when an emergency blood alert is created. */
class EmergencyBloodAlert extends Mailable
{
    public function __construct(public EmergencyAlert $alert, public Donor $donor) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: strtoupper($this->alert->urgency) . ': ' . $this->alert->blood_group . ' blood needed in ' . $this->alert->city);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.emergency-alert');
    }
}
