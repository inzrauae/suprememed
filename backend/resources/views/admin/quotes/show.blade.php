@extends('layouts.admin')
@section('title', $quote->reference().' · '.$quote->name)
@section('actions')
<a class="btn" href="{{ route('admin.invoices.create', ['quote' => $quote->id]) }}">Create invoice</a>
<a class="btn" href="{{ route('admin.quotes.quotations.create', $quote) }}">Create quotation</a>
<a class="btn btn--ghost" href="mailto:{{ $quote->email }}?subject={{ rawurlencode('Your quotation request '.$quote->reference()) }}">Reply by email</a>
@if (strlen($digits = preg_replace('/\D/', '', (string) $quote->phone)) >= 9)
<a class="btn btn--ghost" href="https://wa.me/{{ str_starts_with($digits, '0') && ! str_starts_with($digits, '00') ? '94'.substr($digits, 1) : ltrim($digits, '0') }}" target="_blank" rel="noopener">WhatsApp</a>
@endif
@endsection
@section('content')
<div class="cols">
  <div>
    <section class="panel">
      <h2>Request</h2>
      <dl>
        <dt>Received</dt><dd>{{ $quote->created_at->format('j M Y, H:i') }} by {{ $quote->channel === 'whatsapp' ? 'WhatsApp button' : 'website form' }}</dd>
        <dt>Company</dt><dd>{{ $quote->company ?: '—' }}</dd>
        <dt>Email</dt><dd>{{ $quote->email }}</dd>
        <dt>Phone</dt><dd>{{ $quote->phone ?: '—' }}</dd>
        <dt>Country</dt><dd>{{ $quote->country ?: '—' }}</dd>
        <dt>Products</dt><dd>{{ implode(', ', $quote->products) ?: 'Not specified' }}</dd>
        <dt>Quantity</dt><dd>{{ $quote->quantity ?: '—' }}</dd>
        <dt>Details</dt><dd class="pre">{{ $quote->message ?: '—' }}</dd>
        @unless ($quote->notified_at)<dt>Email alert</dt><dd class="err">Not sent. Check the mail settings.</dd>@endunless
      </dl>
    </section>
    @if ($quote->quotations->isNotEmpty())
    <section class="panel">
      <h2>Quotations</h2>
      <div class="scroll"><table>
        <thead><tr><th>Number</th><th>Date</th><th>Valid until</th><th class="num">Total</th></tr></thead>
        <tbody>
        @foreach ($quote->quotations as $quotation)
          <tr>
            <td><a href="{{ route('admin.quotations.show', $quotation) }}">{{ $quotation->number() }}</a></td>
            <td>{{ $quotation->issued_on->format('j M Y') }}</td>
            <td>{{ $quotation->valid_until->format('j M Y') }}</td>
            <td class="num">{{ \App\Models\Quotation::CURRENCIES[$quotation->currency] }} {{ \App\Models\Quotation::money($quotation->totalCents()) }}</td>
          </tr>
        @endforeach
        </tbody>
      </table></div>
    </section>
    @endif
    <section class="panel">
      <h2>Internal notes</h2>
      <form method="post" action="{{ route('admin.quotes.note', $quote) }}">@csrf
        <x-field name="body" label="Add a note" rows="3" hint="Only your team can see notes." required />
        <button class="btn">Add note</button>
      </form>
      <br>
      @foreach ($quote->notes as $note)
        <div class="note"><p>{{ $note->body }}</p><small>{{ $note->user?->name ?? 'Deleted user' }} · {{ $note->created_at->format('j M Y, H:i') }}</small></div>
      @endforeach
    </section>
  </div>
  <div>
    <section class="panel">
      <h2>Status</h2>
      <form method="post" action="{{ route('admin.quotes.update', $quote) }}">@csrf @method('put')
        <x-field name="status" label="Current status" :value="$quote->status" :options="\App\Models\Quote::STATUSES" />
        <button class="btn">Update status</button>
      </form>
    </section>
    @can('manage')<x-delete :action="route('admin.quotes.destroy', $quote)" confirm="Delete this request with its notes and quotations? This cannot be undone." />@endcan
  </div>
</div>
@endsection
