@extends('layouts.site', ['path' => 'products.html'])
@section('title')Products | Supra Disposable Protective Wear
@endsection
@section('description')Supra disposable product catalogue: 3-ply face masks, hairnets, hood caps, shoe covers, non-woven gowns and full-length HDPE aprons. Bulk orders welcome.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->products($site->categories()->flatMap->activeProducts)])
@include('partials.json-ld', ['data' => $schema->breadcrumbs('Products', 'products.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Products</span></nav>
    <span class="eyebrow">Product catalogue</span>
    <h1>Our Products<span class="accent">.</span></h1>
    <p>Single-use protective wear made in our own ISO 9001, ISO 13485 and GMP certified facility. Every product is available in bulk. Ask us for pricing and lead times.</p>
  </div>
</section>
<nav class="cat-nav" aria-label="Product categories">
  <div class="container">
    <ul class="cat-nav__list">@foreach ($site->categories() as $c)<li><a href="#{{ $c->slug }}">{{ $c->name }} <small>({{ $c->activeProducts->count() }})</small></a></li>@endforeach</ul>
  </div>
</nav>
@foreach ($site->categories() as $c)
<section class="category" id="{{ $c->slug }}">
  <div class="container">
    <div class="category__head">
      <div><span class="eyebrow">{{ sprintf('%02d', $loop->iteration) }} · {{ $c->label }}</span><h2>{{ $c->name }}</h2></div>
      <p>{{ $c->description }}</p>
    </div>
    <div @class(['items', 'items--2' => $c->activeProducts->count() > 1])>
      @foreach ($c->activeProducts as $p)
        @include('partials.product')
      @endforeach
    </div>
  </div>
</section>
@endforeach
<div class="container"><p class="img-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>Product photos are for illustration. Specifications in the tables and the catalogue apply. Ask us for samples before you place a bulk order.</p></div>
<section class="cta">
  <div class="container">
    <div class="cta__box reveal">
      <div>
        <span class="eyebrow eyebrow--light">Bulk orders</span>
        <h2>Need a bulk quote?</h2>
        <p>Tell us which products and quantities you need. Our sales team will reply with pricing, packing and lead times.</p>
      </div>
      <div class="cta__actions">
        <a class="btn btn--accent" href="{{ url('contact.html') }}#quote">Request a Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost-light" href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Catalogue (PDF)</a>
      </div>
    </div>
  </div>
</section>
@endsection
