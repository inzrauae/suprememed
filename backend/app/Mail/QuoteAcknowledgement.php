<?php

namespace App\Mail;

use App\Models\Quote;
use App\Support\Site;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Repeats nothing the visitor typed, so the form cannot be used to send someone else a message. */
class QuoteAcknowledgement extends Mailable
{
    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address(app(Site::class)->get('email'))],
            subject: 'We received your quotation request ('.$this->quote->reference().')',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.quote-acknowledgement', text: 'mail.quote-acknowledgement-text');
    }
}
