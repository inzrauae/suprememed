@extends('layouts.admin')
@section('title', 'Dashboard')
@section('actions')@can('manage')<a class="btn" href="{{ route('admin.posts.create') }}">Add blog post</a>@endcan @endsection
@section('content')
@if ($unsent)<div class="flash flash--bad">{{ $unsent }} recent {{ Str::plural('request', $unsent) }} could not be emailed to you. {{ $unsent === 1 ? 'It is' : 'They are' }} saved under Quotes. @can('manage')Use <a href="{{ route('admin.settings') }}">Settings</a> to send a test email.@endcan</div>@endif
<div class="stats">
  <div class="stat"><strong>{{ $thisMonth }}</strong>This month</div>
  @foreach (['new', 'contacted', 'quoted', 'won', 'lost'] as $status)
    <a class="stat" href="{{ route('admin.quotes.index', ['status' => $status]) }}"><strong>{{ $counts[$status] ?? 0 }}</strong>{{ \App\Models\Quote::STATUSES[$status] }}</a>
  @endforeach
</div>
<div class="cols">
  <section class="panel"><h2>Latest requests</h2>@include('admin.quotes.table', ['quotes' => $recent])</section>
  <section class="panel">
    <h2>Most requested, last 90 days</h2>
    @forelse ($popular as $name => $total)
      @if ($loop->first)<table><tbody>@endif
      <tr><td>{{ $name }}</td><td style="text-align:right"><strong>{{ $total }}</strong></td></tr>
      @if ($loop->last)</tbody></table>@endif
    @empty
      <p class="empty">Products appear here once requests come in.</p>
    @endforelse
  </section>
</div>
@endsection
