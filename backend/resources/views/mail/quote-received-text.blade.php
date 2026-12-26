Quotation request {{ $quote->reference() }}

@foreach (['Name' => $quote->name, 'Company' => $quote->company, 'Email' => $quote->email, 'Phone' => $quote->phone, 'Country' => $quote->country, 'Products' => implode(', ', $quote->products) ?: 'Not specified', 'Quantity' => $quote->quantity, 'Details' => $quote->message] as $label => $value)
@if ($value)
{{ $label }}: {!! $value !!}
@endif
@endforeach

Open in the admin panel: {{ route('admin.quotes.show', $quote) }}
Reply to this email to answer the buyer.
