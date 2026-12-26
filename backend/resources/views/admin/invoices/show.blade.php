@extends('layouts.admin')
@php($company = config('supra.document'))
@php($money = \App\Models\Invoice::money(...))
@php($symbol = \App\Models\Invoice::CURRENCIES[$invoice->currency])
@section('title', 'Invoice '.$invoice->number())
@section('actions')
<button class="btn" type="button" onclick="window.print()">Print / Save as PDF</button>
<a class="btn btn--ghost" href="{{ route('admin.invoices.edit', $invoice) }}">Edit</a>
<a class="btn btn--ghost" href="{{ route('admin.invoices.index') }}">All invoices</a>
@can('manage')<x-delete :action="route('admin.invoices.destroy', $invoice)" confirm="Delete this invoice? This cannot be undone." />@endcan
@endsection
@section('content')
<article class="doc">
  <header class="doc__head">
    <div><img src="{{ asset('assets/img/logo-full.png') }}" alt="Supra"><small>{{ $company['tagline'] }}</small></div>
    <address><strong>{{ $company['name'] }}<br>@foreach ($company['address'] as $line){{ $line }}<br>@endforeach</strong>
      <small>@foreach ($company['phones'] as $phone)Tel: {{ $phone }}<br>@endforeach Email: {{ $company['email'] }}</small></address>
  </header>
  <h2>TAX INVOICE</h2>
  <div class="doc__pair">
    <div class="doc__box"><b>Date of Invoice:</b> {{ $invoice->issued_on->format('d/m/Y') }}</div>
    <div class="doc__box"><b>Invoice No:</b> {{ $invoice->number() }}<br><b>P.O. No:</b> {{ $invoice->po_number }}</div>
    <div class="doc__box"><b>Supplier's TIN:</b> {{ $company['tin'] }}<br><b>Supplier's Name:</b> {{ $company['name'] }}<br><b>Address:</b> {{ implode(', ', $company['address']) }}<br><b>Telephone No:</b> {{ $company['phones'][0] }}</div>
    <div class="doc__box"><b>Purchaser's TIN:</b> {{ $invoice->customer_tin }}<br><b>Purchaser's Name:</b> {{ $invoice->customer_name }}<br><b>Address:</b> <span class="pre">{{ $invoice->customer_address }}</span><br><b>Telephone No:</b> {{ $invoice->customer_phone }}</div>
    <div class="doc__box"><b>Date of Delivery:</b> {{ $invoice->delivery_on?->format('d/m/Y') }}</div>
    <div class="doc__box"><b>Place of Supply:</b><br>{{ $invoice->place_of_supply }}</div>
  </div>
  <table>
    <thead><tr><th>Code No</th><th>Description</th><th>PK Size</th><th>Qty</th><th>Unit Price</th><th>Amount Excluding VAT ({{ $symbol }})</th></tr></thead>
    <tbody>
      @foreach ($invoice->items as $item)
        <tr><td class="mid">{{ $loop->iteration }}</td><td>{{ $item['description'] }}</td><td class="mid">{{ $item['pack'] }}</td><td class="mid">{{ number_format($item['qty']) }}</td><td class="num">{{ number_format($item['price'], 2) }}</td><td class="num">{{ $money($invoice::lineCents($item)) }}</td></tr>
      @endforeach
      <tr><th colspan="5">Total Value of Supply</th><td class="num">{{ $money($invoice->subtotalCents()) }}</td></tr>
      <tr><th colspan="5">VAT Amount (Total Value of Supply @ {{ $invoice->vat_rate }}%)</th><td class="num">{{ $money($invoice->vatCents()) }}</td></tr>
      <tr><th colspan="5">Total Amount Including VAT ({{ $symbol }})</th><td class="num"><b>{{ $money($invoice->totalCents()) }}</b></td></tr>
      <tr><th colspan="6">Total Amount in Words - {{ $invoice->totalInWords() }}</th></tr>
      @if ($invoice->payment_terms)<tr><th colspan="6">Mode of Payment: {{ $invoice->payment_terms }}</th></tr>@endif
      @if ($invoice->delivery)<tr><th colspan="6">Delivery: {{ $invoice->delivery }}</th></tr>@endif
      <tr><th colspan="6">Cheques should be drawn in favour of {{ $company['name'] }}</th></tr>
    </tbody>
  </table>
  @if ($invoice->notes)<p class="pre">{{ $invoice->notes }}</p>@endif
  <p>No. of Items: {{ count($invoice->items) }} <span style="float:right">Received the above goods in condition</span></p>
  <div class="doc__sign"><span>Prepared By{{ $invoice->user ? ': '.$invoice->user->name : '' }}</span><span>Checked By</span><span>Received By</span></div>
  <footer>Supra is a registered trade mark of {{ $company['name'] }}. Company Registration Number: {{ $company['registration'] }}</footer>
</article>
@endsection
