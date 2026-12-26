@extends('layouts.site', ['path' => 'industries.html'])
@section('title')Industries &amp; Product Kits | Supra Disposable Protective Wear
@endsection
@section('description')Recommended Supra disposable product kits for hospitals, food processing, labs and cleanrooms, nursing homes, manufacturing, salons and government buyers.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->breadcrumbs('Industries', 'industries.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Industries</span></nav>
    <span class="eyebrow">Industries &amp; product kits</span>
    <h1>The right protection for every sector<span class="accent">.</span></h1>
    <p>Start from a recommended kit for your industry, then adjust the products and quantities to suit you. One quote covers the whole kit.</p>
  </div>
</section>
<nav class="cat-nav" aria-label="Industries">
  <div class="container">
    <ul class="cat-nav__list"><li><a href="#hospitals">Hospitals &amp; clinics</a></li><li><a href="#food">Food processing &amp; catering</a></li><li><a href="#labs">Labs, pharma &amp; cleanrooms</a></li><li><a href="#care">Nursing homes</a></li><li><a href="#manufacturing">Manufacturing &amp; industry</a></li><li><a href="#salons">Beauty, salons &amp; spas</a></li><li><a href="#government">Government &amp; public sector</a></li></ul>
  </div>
</nav>
<section class="section">
  <div class="container">
    <div class="sectors">
      <article class="sector reveal" id="hospitals">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg></div><div><h3>Hospitals &amp; clinics</h3><p class="sector__where">Wards, operating theatres, outpatient and dental clinics.</p></div></div>
        <p>Single-use barrier wear for staff, patients and visitors, supplied in volumes that keep wards and theatres stocked.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.hospitals.products')])
      </article><article class="sector reveal" id="food">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 3 2h3Zm0 0v7"/></svg></div><div><h3>Food processing &amp; catering</h3><p class="sector__where">Production lines, central kitchens, bakeries and catering.</p></div></div>
        <p>Keep hair, fluids and outside dirt away from food, and help your teams meet hygiene and audit requirements.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.food.products')])
      </article><article class="sector reveal" id="labs">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg></div><div><h3>Labs, pharma &amp; cleanrooms</h3><p class="sector__where">Laboratories, pharmaceutical plants and controlled areas.</p></div></div>
        <p>Head-to-toe coverage that limits particles and contamination where processes must stay clean.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.labs.products')])
      </article><article class="sector reveal" id="care">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><h3>Nursing homes</h3><p class="sector__where">Elderly care homes and community carers.</p></div></div>
        <p>Practical protection for daily personal care, cleaning and handling, for carers and the people they look after.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.care.products')])
      </article><article class="sector reveal" id="manufacturing">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></div><div><h3>Manufacturing &amp; industry</h3><p class="sector__where">Electronics, assembly and packaging lines.</p></div></div>
        <p>Low-cost, single-use cover that keeps people and products clean, from the shop floor to the packing room.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.manufacturing.products')])
      </article><article class="sector reveal" id="salons">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="6" r="3"/><path d="M8.12 8.12 12 12"/><path d="M20 4 8.12 15.88"/><circle cx="6" cy="18" r="3"/><path d="M14.8 14.8 20 20"/></svg></div><div><h3>Beauty, salons &amp; spas</h3><p class="sector__where">Hair and beauty salons, spas and cosmetic clinics.</p></div></div>
        <p>Hygienic, disposable cover for treatments, colouring and client care.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.salons.products')])
      </article><article class="sector reveal" id="government">
        <div class="sector__head"><div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="M12 2 20 7H4z"/></svg></div><div><h3>Government &amp; public sector</h3><p class="sector__where">Public hospitals, institutions and tenders.</p></div></div>
        <p>As a primary supplier to the Sri Lankan government, we supply in bulk to the quantity, packing and documents tenders call for.</p>
        @include('partials.kit', ['slugs' => config('supra.kits.government.products')])
      </article>
      <article class="sector sector--cta reveal">
        <div class="sector__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
        <h3>Need a custom mix?</h3>
        <p>Tell us your setting, number of staff and how often you restock. We will suggest products and quantities and send you one quotation.</p>
        <div class="sector__actions">
          <a class="btn btn--accent btn--sm" href="{{ url('contact.html') }}#quote">Request a Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
          <a class="btn btn--ghost-light btn--sm" href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener"><svg class="" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg> WhatsApp</a>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section--muted" id="guide">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Selection guide</span><h2>Which products does each sector use?</h2>
      <p>A quick reference for procurement teams. Every product is available in bulk, so you can order any combination.</p></div>
      <a class="btn btn--ghost" href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Full catalogue (PDF)</a>
    </div>
    <div class="table-wrap reveal">
      <table class="ref-table matrix">
        <caption class="sr-only">Recommended Supra products by sector</caption>
        <thead><tr><th scope="col">Product</th><th scope="col">Hospitals</th><th scope="col">Food</th><th scope="col">Labs</th><th scope="col">Care</th><th scope="col">Industry</th><th scope="col">Salons</th><th scope="col">Govt.</th></tr></thead>
        <tbody>@foreach ($site->categories()->flatMap->activeProducts as $p) @if (collect(config('supra.kits'))->contains(fn ($kit) => in_array($p->slug, $kit['products'])))<tr><th scope="row"><a href="{{ url('products.html') }}#{{ $p->slug }}">{{ $p->name }}</a></th>@foreach (config('supra.kits') as $kit)<td data-label="{{ $kit['label'] }}">@if (in_array($p->slug, $kit['products']))<span class="dot-yes" title="Recommended"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg></span><span class="sr-only">Recommended</span>@else <span class="dot-no" aria-hidden="true">–</span><span class="sr-only">Not in kit</span> @endif</td>@endforeach</tr>@endif @endforeach</tbody>
      </table>
    </div>
  </div>
</section>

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
