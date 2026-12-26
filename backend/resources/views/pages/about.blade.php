@extends('layouts.site', ['path' => 'about.html'])
@section('title')About Us | Supreme Med (Pvt) Ltd – Supra
@endsection
@section('description')Supreme Med (Pvt) Ltd has manufactured Supra disposable protective wear in Kottawa, Sri Lanka since 2011. ISO 9001, ISO 13485 and GMP certified, and a supplier to the Sri Lankan government.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->breadcrumbs('About Us', 'about.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>About Us</span></nav>
    <span class="eyebrow">About Supreme Med</span>
    <h1>Manufacturing since 2011<span class="accent">.</span></h1>
    <p>A Sri Lankan manufacturer of disposable hygiene products, supplying healthcare facilities worldwide and the Sri Lankan government.</p>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div class="split__media reveal">
      <img src="{{ asset('assets/img/factory.webp') }}" srcset="{{ asset('assets/img/factory-sm.webp') }} 720w, {{ asset('assets/img/factory.webp') }} 1254w" sizes="(max-width: 720px) 92vw, (max-width: 1024px) 60vw, 620px" alt="Face masks on an automated production line" loading="lazy">
      <div class="split__badge"><strong>2011</strong><small>Founded in Sri Lanka</small></div>
    </div>
    <div class="split__body reveal">
      <span class="eyebrow">Who we are</span>
      <h2>Protection you can rely on</h2>
      <p class="lead">We are a leading manufacturer of disposable hygiene products based in Kottawa, Sri Lanka.</p>
      <p>We make high-quality, affordable products for individuals and businesses, including face masks, gowns, aprons and other hygiene essentials. Every product is made from carefully sourced materials under strict quality control.</p>
      <p>We aim to give every customer reliable products, excellent service and the best possible experience.</p>
    </div>
  </div>
</section>

<section class="section section--muted" id="facility">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Inside our facility</span><h2>Where Supra products are made</h2>
      <p>Photos from our production facility: clean production areas, automated lines and careful hand packing.</p></div>
      <a class="btn btn--ghost" href="{{ url('contact.html') }}">Ask about our facility <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
    </div>
    <div class="gallery">
      <figure class="gallery__item reveal"><img src="{{ asset('assets/img/facility-cleanroom.png') }}" alt="Staff in full protective garments handling gowns in a clean production area" loading="lazy"><figcaption><strong>Clean production areas</strong>Garments handled by fully gowned staff.</figcaption></figure>
      <figure class="gallery__item reveal"><img src="{{ asset('assets/img/facility-line.png') }}" alt="Automated mask production machine" loading="lazy"><figcaption><strong>Automated production lines</strong>Machine-made masks for consistent quality.</figcaption></figure>
      <figure class="gallery__item reveal"><img src="{{ asset('assets/img/facility-packing.png') }}" alt="Staff packing products at a packing table" loading="lazy"><figcaption><strong>Careful packing</strong>Products counted and packed by our team.</figcaption></figure>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="container stats">
    <div class="stat"><div class="stat__num">2011</div><div class="stat__label">Year founded</div></div>
    <div class="stat"><div class="stat__num">15<span>+</span></div><div class="stat__label">Years of manufacturing</div></div>
    <div class="stat"><div class="stat__num">7</div><div class="stat__label">Products in 5 categories</div></div>
    <div class="stat"><div class="stat__num">3</div><div class="stat__label">Certifications: ISO 9001, ISO 13485 &amp; GMP</div></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">What we stand for</span><h2>Built on four commitments</h2></div>
    </div>
    <div class="pillars">
      <div class="pillar reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg></div><div><h3>Who we are</h3><p>A Colombo-area manufacturer with over 15 years of experience since 2011. We are a primary supplier to healthcare facilities worldwide and to the Sri Lankan government.</p></div></div>
      <div class="pillar reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></div><div><h3>Our products</h3><p>High-quality, affordable disposable face masks, gowns, aprons and hygiene products, designed for maximum protection and comfort.</p></div></div>
      <div class="pillar reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg></div><div><h3>Uncompromising quality</h3><p>Carefully sourced materials and strict quality control standards across all our facilities.</p></div></div>
      <div class="pillar reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></div><div><h3>Supply chain value</h3><p>Buying directly from the manufacturer gives you certified medical-grade quality, cost-efficiency and a resilient supply chain that removes inventory risk.</p></div></div>
    </div>
  </div>
</section>

<section class="section section--muted" id="quality">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Quality &amp; certifications</span><h2>Certified to international standards</h2>
      <p>Independent certification and government trust back up our quality standards.</p></div>
    </div>
    <div class="certs">
      <div class="cert reveal"><div class="cert__seal"><span>ISO<small>9001</small></span></div><h3>ISO 9001 Certification</h3><p>Our quality management system is independently certified to ISO 9001.</p></div>
      <div class="cert reveal"><div class="cert__seal"><span>ISO<small>13485</small></span></div><h3>ISO 13485 Certification</h3><p>Our quality management system for medical devices is certified to ISO 13485.</p></div>
      <div class="cert reveal"><div class="cert__seal"><span>GMP<small>CERT.</small></span></div><h3>GMP Certification</h3><p>Our production follows Good Manufacturing Practice, covered by a certificate of compliance.</p></div>
      <div class="cert reveal"><div class="cert__seal"><span>LK<small>GOVT</small></span></div><h3>Government supplier</h3><p>Trusted as a primary supplier of disposable protective wear to the Sri Lankan government.</p></div>
    </div>
    <div class="doc-request reveal">
      <div class="doc-request__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></div>
      <div><strong>Need certificate copies for your supplier file?</strong><span>We'll send copies of our certificates and any other documents your procurement team needs.</span></div>
      <a class="btn btn--primary" href="mailto:{{ $site->get('email') }}?subject=Request%20for%20certificate%20copies"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg> Request copies</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">How we work</span><h2>From raw material to your door</h2></div>
    </div>
    <div class="steps">
      <div class="step reveal"><div class="step__n">01</div><h3>Sourcing</h3><p>We carefully select non-woven PP and HDPE materials from trusted suppliers.</p></div>
      <div class="step reveal"><div class="step__n">02</div><h3>Production &amp; QC</h3><p>Products are made on our own lines in Kottawa and checked against strict quality standards.</p></div>
      <div class="step reveal"><div class="step__n">03</div><h3>Packing &amp; delivery</h3><p>Products are packed hygienically in boxes and packs, then supplied in bulk to customers in Sri Lanka and overseas.</p></div>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Our locations</span><h2>Visit us</h2></div>
    </div>
    <div class="locations">
      <div class="location reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg></div><div><h3>Head office</h3><p>{{ $site->get('office_address') }}</p><a class="text-link" href="{{ $site->mapUrl('office_address') }}" target="_blank" rel="noopener">Get directions <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></div></div>
      <div class="location reveal"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></div><div><h3>Factory</h3><p>{{ $site->get('factory_address') }}</p><a class="text-link" href="{{ $site->mapUrl('factory_address') }}" target="_blank" rel="noopener">Get directions <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></div></div>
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
