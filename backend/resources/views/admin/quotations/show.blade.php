@extends('layouts.admin')
@php($company = config('supra.document'))
@php($money = \App\Models\Quotation::money(...))
@php($symbol = \App\Models\Quotation::CURRENCIES[$quotation->currency])
@section('title', 'Quotation '.$quotation->number())
@section('actions')
<button class="btn" type="button" onclick="window.print()">Print / Save as PDF</button>
<a class="btn btn--ghost" href="{{ route('admin.quotations.edit', $quotation) }}">Edit</a>
<a class="btn btn--ghost" href="{{ route('admin.quotes.show', $quotation->quote) }}">Back to request</a>
@can('manage')<x-delete :action="route('admin.quotations.destroy', $quotation)" confirm="Delete this quotation? This cannot be undone." />@endcan
@endsection
@section('content')
<article class="doc">
  <header class="doc__head">
    <div><img src="{{ asset('assets/img/logo-full.png') }}" alt="Supra"><small>{{ $company['tagline'] }}</small></div>
    <address><strong>{{ $company['name'] }}<br>@foreach ($company['address'] as $line){{ $line }}<br>@endforeach</strong>
      <small>@foreach ($company['phones'] as $phone)Tel: {{ $phone }}<br>@endforeach Email: {{ $company['email'] }}</small></address>
  </header>
  <h2>QUOTATION</h2>
  <div class="doc__pair">
    <div class="doc__box"><b>Date of Quotation:</b> {{ $quotation->issued_on->format('d/m/Y') }}<br><b>Valid Until:</b> {{ $quotation->valid_until->format('d/m/Y') }}</div>
    <div class="doc__box"><b>Quotation No:</b> {{ $quotation->number() }}<br><b>Your Request:</b> {{ $quotation->quote->reference() }}</div>
    <div class="doc__box"><b>Supplier's TIN:</b> {{ $company['tin'] }}<br><b>Supplier's Name:</b> {{ $company['name'] }}<br><b>Address:</b> {{ implode(', ', $company['address']) }}<br><b>Telephone No:</b> {{ $company['phones'][0] }}</div>
    <div class="doc__box"><b>Customer's TIN:</b> {{ $quotation->customer_tin }}<br><b>Customer's Name:</b> {{ $quotation->customer_name }}<br><b>Address:</b> <span class="pre">{{ $quotation->customer_address }}</span><br><b>Telephone No:</b> {{ $quotation->customer_phone }}</div>
  </div>
  <table>
    <thead><tr><th>No</th><th>Description</th><th>PK Size</th><th>Qty</th><th>Unit Price</th><th>Amount Excluding VAT ({{ $symbol }})</th></tr></thead>
    <tbody>
      @foreach ($quotation->items as $item)
        <tr><td class="mid">{{ $loop->iteration }}</td><td>{{ $item['description'] }}</td><td class="mid">{{ $item['pack'] }}</td><td class="mid">{{ number_format($item['qty']) }}</td><td class="num">{{ number_format($item['price'], 2) }}</td><td class="num">{{ $money($quotation::lineCents($item)) }}</td></tr>
      @endforeach
      <tr><th colspan="5">Total Value of Supply</th><td class="num">{{ $money($quotation->subtotalCents()) }}</td></tr>
      <tr><th colspan="5">VAT Amount (Total Value of Supply @ {{ $quotation->vat_rate }}%)</th><td class="num">{{ $money($quotation->vatCents()) }}</td></tr>
      <tr><th colspan="5">Total Amount Including VAT ({{ $symbol }})</th><td class="num"><b>{{ $money($quotation->totalCents()) }}</b></td></tr>
      <tr><th colspan="6">Total Amount in Words - {{ $quotation->totalInWords() }}</th></tr>
      @if ($quotation->payment_terms)<tr><th colspan="6">Mode of Payment: {{ $quotation->payment_terms }}</th></tr>@endif
      @if ($quotation->delivery)<tr><th colspan="6">Delivery: {{ $quotation->delivery }}</th></tr>@endif
      <tr><th colspan="6">Cheques should be drawn in favour of {{ $company['name'] }}</th></tr>
    </tbody>
  </table>
  @if ($quotation->notes)<p class="pre">{{ $quotation->notes }}</p>@endif
  <div class="doc__sign"><span>Prepared By{{ $quotation->user ? ': '.$quotation->user->name : '' }}</span><span>Checked By</span><span>Accepted By (Customer)</span></div>
  <footer>Supra is a registered trade mark of {{ $company['name'] }}. Company Registration Number: {{ $company['registration'] }}</footer>
</article>
@endsection
