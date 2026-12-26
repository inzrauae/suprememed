@extends('layouts.site', ['path' => 'wholesale.html'])
@section('title')Wholesale &amp; Bulk Supply | Supreme Med (Pvt) Ltd – Supra
@endsection
@section('description')Buy Supra disposable protective wear direct from the manufacturer. Company profile, packing reference, ordering process and buyer FAQ for distributors, hospitals and government buyers.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->faqs($faqs)])
@include('partials.json-ld', ['data' => $schema->breadcrumbs('Wholesale', 'wholesale.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container page-hero__split">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Wholesale</span></nav>
      <span class="eyebrow">Wholesale &amp; bulk supply</span>
      <h1>Buy direct from the manufacturer<span class="accent">.</span></h1>
      <p>Supreme Med supplies distributors, healthcare facilities, businesses and government buyers with Supra disposable protective wear. You deal directly with our factory, with no middlemen.</p>
      <div class="hero__actions" style="margin-top:30px">
        <a class="btn btn--primary" href="{{ url('contact.html') }}#quote">Request a Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost" href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Download catalogue (PDF)</a>
      </div>
    </div>
    <a class="doc-card" href="{{ $site->catalogueUrl() }}" download>
      <div class="doc-card__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div>
      <div><strong>Supra Product Catalogue</strong><span>PDF · 8 pages · 6.5 MB</span><span>Specs, packing and colours for every product</span></div>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
    </a>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Buyer assurance</span><h2>Why buyers choose Supra</h2>
      <p>Everything you need to know before placing a bulk order with us.</p></div>
    </div>
    <div class="assure">
      <div class="assure__item reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></div><h3>Direct manufacturer</h3><p>Our own production lines in Kottawa, Sri Lanka. You buy from the factory, not a reseller.</p></div>
      <div class="assure__item reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg></div><h3>Certified quality system</h3><p>ISO 9001 and ISO 13485 certified quality management, with production following GMP.</p></div>
      <div class="assure__item reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div><h3>Published specifications</h3><p>Materials, thickness (GSM), packing and colours are documented for every product, so you know exactly what you're ordering.</p></div>
      <div class="assure__item reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r="1"/></svg></div><h3>Written quotations</h3><p>Clear pricing, packing and lead time in writing before you commit.</p></div>
      <div class="assure__item reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/></svg></div><h3>Built for repeat orders</h3><p>Steady local production for regular, recurring supply, which reduces your inventory risk.</p></div>
      <div class="assure__item reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg></div><h3>Direct contact</h3><p>Speak to our sales team by phone, WhatsApp or email, from first inquiry to delivery.</p></div>
    </div>
  </div>
</section>

<section class="section section--muted" id="profile">
  <div class="container split split--top">
    <div class="reveal">
      <span class="eyebrow">Company profile</span>
      <h2>Verify us before you buy</h2>
      <p class="lead">We encourage every buyer to check who they are dealing with. Here are our company details.</p>
      <ul class="verify">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg><div><strong>Registered company</strong>Supreme Med (Pvt) Ltd</div></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg><div><strong>Head office</strong>{{ $site->get('office_address') }}</div></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg><div><strong>Factory</strong>{{ $site->get('factory_address') }}</div></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg><div><strong>B2B marketplace</strong><a class="text-link" href="https://www.tradewheel.com/co/suprememed-1803528" target="_blank" rel="noopener">Supreme Med on TradeWheel <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a></div></li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg><div><strong>Documents</strong>Ask our team for certificate copies or any other documents you need.</div></li>
      </ul>
    </div>
    <div class="factsheet factsheet--lg reveal">
      <div class="factsheet__head">
        <img src="{{ asset('assets/img/logo-icon.png') }}" alt="">
        <div><strong>Supreme Med (Pvt) Ltd</strong><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Manufacturer · Sri Lanka</span></div>
      </div>
      <dl class="factsheet__list">
        <div><dt>Business type</dt><dd>Manufacturer &amp; supplier</dd></div>
        <div><dt>Brand</dt><dd>Supra</dd></div>
        <div><dt>Year established</dt><dd>2011</dd></div>
        <div><dt>Location</dt><dd>Kottawa &amp; Pannipitiya, Sri Lanka</dd></div>
        <div><dt>Main products</dt><dd>Face masks, hairnets, hood caps, shoe covers, gowns, aprons</dd></div>
        <div><dt>Main materials</dt><dd>Non-woven PP, HDPE</dd></div>
        <div><dt>Certifications</dt><dd>ISO 9001 · ISO 13485 · GMP</dd></div>
        <div><dt>Main customers</dt><dd>Healthcare facilities worldwide, Sri Lankan government</dd></div>
        <div><dt>Markets</dt><dd>Sri Lanka &amp; international</dd></div>
      </dl>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Packing at a glance</span><h2>Product &amp; packing reference</h2>
      <p>A quick reference for purchasing teams. Ask us for anything not listed here.</p></div>
      <a class="btn btn--ghost" href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Catalogue PDF</a>
    </div>
    <div class="table-wrap reveal">
      <table class="ref-table">
        <thead><tr><th scope="col">Product</th><th scope="col">Code</th><th scope="col">Material</th><th scope="col">Thickness</th><th scope="col">Packing / size</th><th scope="col">Colours</th><th scope="col"><span class="sr-only">Action</span></th></tr></thead>
        <tbody>@foreach ($site->categories()->flatMap->activeProducts as $p)<tr><th scope="row">{{ $p->name }}</th><td data-label="Code">{{ $p->code ?: '—' }}</td><td data-label="Material">{{ $p->material }}</td><td data-label="Thickness">{{ $p->thickness ?: '—' }}</td><td data-label="Packing / size">{{ $p->packing ?: '—' }}</td><td data-label="Colours">@if ($p->colours)<span class="swatches">@foreach ($p->colours as $colour)<span class="swatch" style="background: {{ config('supra.colours')[$colour] ?? '#ffffff' }}" title="{{ $colour }}"></span>@endforeach<span class="swatch-label">{{ implode(' / ', $p->colours) }}</span></span>@else — @endif</td><td><a class="text-link" href="{{ url('contact.html') }}?product={{ $p->slug }}#quote">Request quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></td></tr>@endforeach</tbody>
      </table>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Ordering process</span><h2>From inquiry to delivery</h2></div>
    </div>
    <div class="steps steps--5">
      <div class="step reveal"><div class="step__n">01</div><h3>Inquiry</h3><p>Send the products, quantities and delivery location.</p></div>
      <div class="step reveal"><div class="step__n">02</div><h3>Quotation</h3><p>Receive written pricing, packing and lead time.</p></div>
      <div class="step reveal"><div class="step__n">03</div><h3>Confirmation</h3><p>Agree specifications and terms, then place your order.</p></div>
      <div class="step reveal"><div class="step__n">04</div><h3>Production &amp; QC</h3><p>Made and quality-checked at our Kottawa factory.</p></div>
      <div class="step reveal"><div class="step__n">05</div><h3>Dispatch</h3><p>Packed hygienically and delivered to you.</p></div>
    </div>
  </div>
</section>

<section class="section section--waves">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Who we supply</span><h2>Built for professional buyers</h2></div>
    </div>
    <div class="industries">
      <div class="ind reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg><strong>Distributors &amp; wholesalers</strong><span>Reliable stock for resale, with factory pricing</span></div>
      <div class="ind reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg><strong>Hospitals &amp; healthcare groups</strong><span>Recurring supply for wards, theatres and clinics</span></div>
      <div class="ind reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="M12 2 20 7H4z"/></svg><strong>Government &amp; tenders</strong><span>A trusted primary supplier to the Sri Lankan government</span></div>
      <div class="ind reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg><strong>Businesses &amp; industry</strong><span>Food processing, manufacturing, labs and salons</span></div>
    </div>
  </div>
</section>

<section class="section section--muted" id="faq">
  <div class="container faq-wrap">
    <div>
      <span class="eyebrow">Buyer FAQ</span>
      <h2>Frequently asked questions</h2>
      <p>Can't find what you need? Our sales team is happy to help.</p>
      <div class="btn-row" style="margin-top:24px">
        <a class="btn btn--primary" href="{{ url('contact.html') }}#quote">Ask a question <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost" href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener"><svg class="" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg> WhatsApp</a>
      </div>
    </div>
    <div class="faq">
      @foreach ($faqs as $faq)
      <details class="faq__item" @if ($loop->first) open @endif><summary>{{ $faq->question }}<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><div class="faq__a">{!! $faq->answerHtml() !!}</div></details>
      @endforeach
    </div>
  </div>
</section>

<div style="height:96px"></div>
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
