<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

class QuoteReceived extends Mailable
{
    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->quote->email, Str::squish($this->quote->name))],
            subject: 'Quotation request '.$this->quote->reference().' - '.Str::squish($this->quote->company ?: $this->quote->name),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.quote-received', text: 'mail.quote-received-text');
    }
}
