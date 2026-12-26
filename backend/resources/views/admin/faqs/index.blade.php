@extends('layouts.admin')
@section('title', 'FAQs')
@section('actions')<a class="btn" href="{{ route('admin.faqs.create') }}">Add question</a>@endsection
@section('content')
<section class="panel"><div class="scroll"><table>
  <thead><tr><th>Question</th><th>Home page</th><th>Status</th></tr></thead>
  <tbody>@foreach ($faqs as $faq)
    <tr><td><a href="{{ route('admin.faqs.edit', $faq) }}">{{ $faq->question }}</a></td><td>{{ $faq->show_on_home ? 'Yes' : 'No' }}</td><td><span @class(['badge', 'badge--won' => $faq->is_active])>{{ $faq->is_active ? 'Visible' : 'Hidden' }}</span></td></tr>
  @endforeach</tbody>
</table></div></section>
@endsection
