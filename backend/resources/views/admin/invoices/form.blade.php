@extends('layouts.admin')
@section('title', $invoice->exists ? 'Edit '.$invoice->number() : 'New invoice')
@section('actions')<a class="btn btn--ghost" href="{{ $invoice->exists ? route('admin.invoices.show', $invoice) : route('admin.invoices.index') }}">Cancel</a>@endsection
@section('content')
@if ($quote)
<section class="panel">
  <h2>What {{ $quote->name }} asked for</h2>
  <dl>
    <dt>Products</dt><dd>{{ implode(', ', $quote->products) ?: 'Not specified' }}</dd>
    <dt>Quantity</dt><dd>{{ $quote->quantity ?: '—' }}</dd>
    <dt>Details</dt><dd class="pre">{{ $quote->message ?: '—' }}</dd>
  </dl>
</section>
@endif
<form method="post" action="{{ $invoice->exists ? route('admin.invoices.update', $invoice) : route('admin.invoices.store') }}">
  @csrf <input type="hidden" name="quote_id" value="{{ $quote?->id }}"> @if ($invoice->exists) @method('put') @endif
  <section class="panel">
    <h2>Customer</h2>
    <div class="grid2">
      <x-field name="customer_name" label="Customer name" :value="$invoice->customer_name" maxlength="190" required />
      <x-field name="customer_tin" label="Customer TIN" :value="$invoice->customer_tin" maxlength="60" />
      <x-field name="customer_phone" label="Telephone" :value="$invoice->customer_phone" maxlength="60" />
    </div>
    <x-field name="customer_address" label="Address" rows="2" :value="$invoice->customer_address" maxlength="500" />
  </section>
  @include('admin.items.panel', ['items' => $invoice->items])
  <section class="panel">
    <h2>Terms</h2>
    <div class="grid2">
      <x-field name="invoice_number" label="Invoice number" :value="$invoice->invoice_number" maxlength="60" placeholder="For example: 26DEC_SMP_000027" :hint="$invoice->exists ? 'Leave blank to keep the current number.' : 'Leave blank to number it automatically.'" />
      <x-field name="issued_on" label="Date of invoice" type="date" :value="$invoice->issued_on->format('Y-m-d')" required />
      <x-field name="delivery_on" label="Date of delivery" type="date" :value="$invoice->delivery_on?->format('Y-m-d')" />
      <x-field name="po_number" label="P.O. number" :value="$invoice->po_number" maxlength="100" />
      <x-field name="place_of_supply" label="Place of supply" :value="$invoice->place_of_supply" maxlength="500" />
      <x-field name="currency" label="Currency" :value="$invoice->currency" :options="['LKR' => 'Sri Lankan rupees (Rs.)', 'USD' => 'US dollars (US$)']" />
      <x-field name="vat_rate" label="VAT %" type="number" min="0" max="100" step="0.01" :value="$invoice->vat_rate" hint="Enter 0 when VAT does not apply." required />
      <x-field name="payment_terms" label="Mode of payment" :value="$invoice->payment_terms" maxlength="190" />
      <x-field name="delivery" label="Delivery" :value="$invoice->delivery" placeholder="For example: 7 days after order" maxlength="190" />
    </div>
    <x-field name="notes" label="Notes printed on the invoice" rows="3" :value="$invoice->notes" maxlength="3000" />
  </section>
  <button class="btn">{{ $invoice->exists ? 'Save invoice' : 'Create invoice' }}</button>
</form>
@endsection
