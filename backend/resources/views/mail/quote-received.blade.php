<div style="font:15px/1.6 Arial,sans-serif;color:#161a33;max-width:600px">
<h2 style="color:#1f1d5e">Quotation request {{ $quote->reference() }}</h2>
<table cellpadding="6" style="border-collapse:collapse">
@foreach (['Name' => $quote->name, 'Company' => $quote->company, 'Email' => $quote->email, 'Phone' => $quote->phone, 'Country' => $quote->country, 'Products' => implode(', ', $quote->products) ?: 'Not specified', 'Quantity' => $quote->quantity] as $label => $value)
@if ($value)<tr><td style="color:#667089;vertical-align:top">{{ $label }}</td><td>{{ $value }}</td></tr>@endif
@endforeach
</table>
@if ($quote->message)<p style="white-space:pre-line;border-left:3px solid #f28a1c;padding-left:12px">{{ $quote->message }}</p>@endif
@if ($quote->channel === 'whatsapp')<p>The buyer chose WhatsApp, so you may also receive this request there.</p>@endif
<p><a href="{{ route('admin.quotes.show', $quote) }}">Open in the admin panel</a>, or reply to this email to answer the buyer.</p>
</div>
