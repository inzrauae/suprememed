@extends('layouts.admin')
@section('title', $faq->exists ? 'Edit question' : 'Add question')
@section('actions')@if ($faq->exists)<x-delete :action="route('admin.faqs.destroy', $faq)" confirm="Delete this question?" />@endif @endsection
@section('content')
<form class="panel" method="post" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
  @csrf @if ($faq->exists) @method('put') @endif
  <x-field name="question" label="Question" :value="$faq->question" required />
  <x-field name="answer" label="Answer" rows="6" :value="$faq->answer" hint="Add a link like this: [products page](products.html)" required />
  <x-field name="sort" label="Position" type="number" min="0" :value="$faq->sort" required />
  <x-toggle name="is_active" label="Visible on the wholesale page" :checked="$faq->is_active" />
  <x-toggle name="show_on_home" label="Also show on the home page" :checked="$faq->show_on_home" />
  <div><button class="btn">Save question</button></div>
</form>
@endsection
