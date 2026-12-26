@extends('layouts.admin')
@section('title', $quotation->exists ? 'Edit '.$quotation->number() : 'New quotation for '.$quote->reference())
@section('actions')<a class="btn btn--ghost" href="{{ $quotation->exists ? route('admin.quotations.show', $quotation) : route('admin.quotes.show', $quote) }}">Cancel</a>@endsection
@section('content')
<section class="panel">
  <h2>What {{ $quote->name }} asked for</h2>
  <dl>
    <dt>Products</dt><dd>{{ implode(', ', $quote->products) ?: 'Not specified' }}</dd>
    <dt>Quantity</dt><dd>{{ $quote->quantity ?: '—' }}</dd>
    <dt>Details</dt><dd class="pre">{{ $quote->message ?: '—' }}</dd>
  </dl>
</section>
<form method="post" action="{{ $quotation->exists ? route('admin.quotations.update', $quotation) : route('admin.quotes.quotations.store', $quote) }}">
  @csrf @if ($quotation->exists) @method('put') @endif
  <section class="panel">
    <h2>Customer</h2>
    <div class="grid2">
      <x-field name="customer_name" label="Customer name" :value="$quotation->customer_name" maxlength="190" required />
      <x-field name="customer_tin" label="Customer TIN" :value="$quotation->customer_tin" maxlength="60" />
      <x-field name="customer_phone" label="Telephone" :value="$quotation->customer_phone" maxlength="60" />
    </div>
    <x-field name="customer_address" label="Address" rows="2" :value="$quotation->customer_address" maxlength="500" />
  </section>
  @include('admin.items.panel', ['items' => $quotation->items])
  <section class="panel">
    <h2>Terms</h2>
    <div class="grid2">
      <x-field name="issued_on" label="Date of quotation" type="date" :value="$quotation->issued_on->format('Y-m-d')" required />
      <x-field name="valid_until" label="Valid until" type="date" :value="$quotation->valid_until->format('Y-m-d')" required />
      <x-field name="currency" label="Currency" :value="$quotation->currency" :options="['LKR' => 'Sri Lankan rupees (Rs.)', 'USD' => 'US dollars (US$)']" />
      <x-field name="vat_rate" label="VAT %" type="number" min="0" max="100" step="0.01" :value="$quotation->vat_rate" hint="Enter 0 when VAT does not apply." required />
      <x-field name="payment_terms" label="Mode of payment" :value="$quotation->payment_terms" maxlength="190" />
      <x-field name="delivery" label="Delivery" :value="$quotation->delivery" placeholder="For example: 7 days after order" maxlength="190" />
    </div>
    <x-field name="notes" label="Notes printed on the quotation" rows="3" :value="$quotation->notes" maxlength="3000" />
  </section>
  <button class="btn">{{ $quotation->exists ? 'Save quotation' : 'Create quotation' }}</button>
</form>
@endsection
