<?php

namespace App\Http\Controllers;

use App\Mail\QuoteAcknowledgement;
use App\Mail\QuoteReceived;
use App\Models\Product;
use App\Models\Quote;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class QuoteController extends Controller
{
    public function store(Request $request, Site $site)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:60'],
            'country' => ['nullable', 'string', 'max:100'],
            'quantity' => ['nullable', 'string', 'max:190'],
            'message' => ['nullable', 'string', 'max:5000'],
            'products' => ['nullable', 'array', 'max:50'],
            'products.*' => ['string', 'max:190'],
            'via' => ['nullable', 'in:website,whatsapp'],
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter a valid email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $whatsapp = ($data['via'] ?? null) === 'whatsapp';

        // Hidden field that people never see: only bots fill it in. Answer as normal so they learn nothing.
        if ($request->filled('website')) {
            return $this->done($request, null);
        }

        $quote = new Quote(collect($data)->except(['products', 'via'])->all());
        $quote->products = Product::where('is_active', true)->whereIn('slug', $data['products'] ?? [])
            ->orderBy('sort')->pluck('name')->all();
        $quote->channel = $whatsapp ? 'whatsapp' : 'website';
        $quote->save();

        $this->notify($quote, $site);

        if ($whatsapp && ! $request->expectsJson()) {
            return redirect()->away($site->whatsappUrl($this->text($quote)));
        }

        return $this->done($request, $quote);
    }

    /** The request is already saved, so a mail problem is logged and flagged in the admin, never shown to the buyer. */
    private function notify(Quote $quote, Site $site): void
    {
        try {
            Mail::to($site->get('notify_email'))->send(new QuoteReceived($quote));
            $quote->forceFill(['notified_at' => now()])->save();
        } catch (Throwable $e) {
            report($e);

            return;
        }

        if ($quote->channel === 'website' && $site->get('send_acknowledgement')) {
            try {
                Mail::to($quote->email)->send(new QuoteAcknowledgement($quote));
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    private function done(Request $request, ?Quote $quote)
    {
        $message = 'Thank you. Your request has been sent'
            .($quote ? ' (reference '.$quote->reference().')' : '').'. Our sales team will reply by email.';

        return $request->expectsJson()
            ? response()->json(['message' => $message], 201)
            : redirect(url('contact.html').'#quote')->with('quote_sent', $message);
    }

    private function text(Quote $quote): string
    {
        $lines = array_filter([
            'Name' => $quote->name,
            'Company' => $quote->company,
            'Email' => $quote->email,
            'Phone' => $quote->phone,
            'Country' => $quote->country,
            'Products' => implode(', ', $quote->products) ?: 'Not specified',
            'Estimated quantity' => $quote->quantity,
        ]);

        return "Quotation request - Supra disposable products\n\n"
            .implode("\n", array_map(fn ($k, $v) => "$k: $v", array_keys($lines), $lines))
            .($quote->message ? "\n\nDetails: ".$quote->message : '');
    }
}
