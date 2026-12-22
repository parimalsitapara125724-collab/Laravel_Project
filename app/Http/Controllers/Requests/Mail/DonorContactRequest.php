<?php

namespace App\Mail;

use App\Models\Donor;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** A hospital or portal staff member asks a donor to get in touch. */
class DonorContactRequest extends Mailable
{
    public function __construct(
        public Donor $donor,
        public string $senderName,
        public string $senderPhone,
        public string $messageText,
        public ?string $bloodGroup = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'A request to contact you about blood donation');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.donor-contact');
    }
}
