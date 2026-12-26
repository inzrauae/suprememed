@extends('layouts.admin')
@section('title', 'Quote requests')
@section('actions')<a class="btn btn--ghost" href="{{ route('admin.quotes.export', array_filter($filters)) }}">Export CSV</a>@endsection
@section('content')
<section class="panel">
  <form class="filters" method="get">
    <x-field name="q" label="Search" :value="$filters['q'] ?? ''" placeholder="Name, company, email or SQ-00012" />
    <x-field name="status" label="Status" :value="$filters['status'] ?? ''" :options="['' => 'All'] + \App\Models\Quote::STATUSES" />
    <x-field name="from" label="From" type="date" :value="$filters['from'] ?? ''" />
    <x-field name="to" label="To" type="date" :value="$filters['to'] ?? ''" />
    <button class="btn">Filter</button>
  </form>
  @include('admin.quotes.table')
  {{ $quotes->links() }}
</section>
@endsection
