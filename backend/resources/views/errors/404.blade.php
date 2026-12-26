@extends('layouts.site', ['path' => null])
@section('title')Page not found | Supra by Supreme Med
@endsection
@section('description')The page you were looking for could not be found.
@endsection
@push('head')
<meta name="robots" content="noindex">
@endpush
@section('content')
<section class="page-hero notfound">
  <div class="container">
    <span class="eyebrow">Error 404</span>
    <h1>Page not found<span class="accent">.</span></h1>
    <p>The page you're looking for may have moved. Try one of these instead:</p>
    <div class="hero__actions" style="margin-top:30px">
      <a class="btn btn--primary" href="{{ url('/') }}">Go to homepage <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
      <a class="btn btn--ghost" href="{{ url('products.html') }}">View products</a>
      <a class="btn btn--ghost" href="{{ url('contact.html') }}">Contact us</a>
    </div>
  </div>
</section>
@endsection
