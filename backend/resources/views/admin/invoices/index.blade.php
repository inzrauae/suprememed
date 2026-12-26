@extends('layouts.admin')
@section('title', 'Invoices')
@section('actions')<a class="btn" href="{{ route('admin.invoices.create') }}">Create invoice</a>@endsection
@section('content')
<section class="panel"><div class="scroll"><table><thead><tr><th>Number</th><th>Customer</th><th>Date</th><th>Total including VAT</th></tr></thead><tbody>
@forelse ($invoices as $invoice)
<tr><td><a href="{{ route('admin.invoices.show', $invoice) }}">{{ $invoice->number() }}</a></td><td>{{ $invoice->customer_name }}</td><td>{{ $invoice->issued_on->format('d/m/Y') }}</td><td>{{ $invoice->currency }} {{ $invoice::money($invoice->totalCents()) }}</td></tr>
@empty<tr><td colspan="4">No invoices yet.</td></tr>@endforelse
</tbody></table></div>{{ $invoices->links('admin.pagination') }}</section>
@endsection
