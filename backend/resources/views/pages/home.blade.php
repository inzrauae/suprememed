@extends('layouts.site', ['path' => ''])
@section('title')Supra | Disposable Protective Wear by Supreme Med (Pvt) Ltd
@endsection
@section('description')Supreme Med (Pvt) Ltd manufactures Supra disposable face masks, gowns, aprons, shoe covers and hair nets in Sri Lanka. ISO 9001, ISO 13485 and GMP certified, since 2011.
@endsection
@push('head')
<link rel="preload" as="image" href="{{ asset('assets/img/hero-main.webp') }}" imagesrcset="{{ asset('assets/img/hero-main-sm.webp') }} 768w, {{ asset('assets/img/hero-main-md.webp') }} 1200w, {{ asset('assets/img/hero-main.webp') }} 1672w" imagesizes="(max-width: 720px) max(100vw, 570px), (max-width: 1024px) 215vw, 100vw" fetchpriority="high">
@endpush
@section('content')
<section class="hero">
  <div class="hero__background" aria-hidden="true">
    <img src="{{ asset('assets/img/hero-main.webp') }}" srcset="{{ asset('assets/img/hero-main-sm.webp') }} 768w, {{ asset('assets/img/hero-main-md.webp') }} 1200w, {{ asset('assets/img/hero-main.webp') }} 1672w" sizes="(max-width: 720px) max(100vw, 570px), (max-width: 1024px) 215vw, 100vw" alt="" fetchpriority="high" decoding="async" width="1672" height="941">
  </div>
  <div class="container hero__inner">
    <div class="hero__content">
      <span class="eyebrow">Manufacturing since 2011</span>
      <h1>Disposable<br>Protective Wear<span class="accent">.</span></h1>
      <p class="hero__lead">Supreme Med (Pvt) Ltd manufactures certified single-use essentials for healthcare, food service and industry, direct from our factory in Sri Lanka.</p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="{{ url('products.html') }}">Explore Products <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost" href="{{ url('contact.html') }}#quote">Request a Quote</a>
      </div>
      <p class="hero__note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Bulk supply for hospitals, distributors and government buyers</p>
    </div>
  </div>
</section>

<section class="quick" aria-label="Quick actions">
  <div class="container quick__grid">
    <a href="{{ $site->telUrl() }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>Call</span></a>
    <a href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener"><svg class="" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg><span>WhatsApp</span></a>
    <a href="mailto:{{ $site->get('email') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><span>Email</span></a>
    <a href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg><span>Catalogue</span></a>
  </div>
</section>

<section class="trust" aria-label="Why buyers trust Supra">
  <div class="container">
    <div class="trust__grid">
      <div class="trust__item"><div class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/></svg></div><div><strong>Since 2011</strong><span>Over 15 years of manufacturing</span></div></div>
      <div class="trust__item"><div class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></svg></div><div><strong>ISO 9001 &amp; 13485</strong><span>Certified quality management</span></div></div>
      <div class="trust__item"><div class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg></div><div><strong>GMP certified</strong><span>Good Manufacturing Practice</span></div></div>
      <div class="trust__item"><div class="trust__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="M12 2 20 7H4z"/></svg></div><div><strong>Govt. supplier</strong><span>Primary supplier to Sri Lanka</span></div></div>
    </div>
  </div>
</section>

<section class="section" id="products">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Product catalogue</span>
        <h2>Our Products</h2>
        <p>Five product lines in non-woven PP and HDPE, made and packed in our own facility.</p>
      </div>
      <div class="btn-row">
        <a class="btn btn--ghost" href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Catalogue PDF</a>
        <a class="btn btn--primary" href="{{ url('products.html') }}">All products <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
      </div>
    </div>
    <div class="product-grid">
      @foreach ($homeCategories as $c)
      <a class="p-card reveal" href="{{ url('products.html') }}#{{ $c->slug }}">
        @php($p = $c->activeProducts[0])
        <div class="p-card__img"><img src="{{ $p->imageUrl() }}" @if ($p->image) srcset="{{ $p->imageUrl('-sm') }} 720w, {{ $p->imageUrl() }} 1254w" sizes="(max-width: 720px) 92vw, (max-width: 1024px) 60vw, 620px" @endif alt="" loading="lazy"></div>
        <div class="p-card__body">
          <span class="p-card__cat">{{ $c->activeProducts->count() }} {{ Str::plural('product', $c->activeProducts->count()) }}</span>
          <h3>{{ $c->name }}</h3>
          <p class="p-card__meta">{{ $c->summary }}</p>
          <span class="p-card__more">View details <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></span>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>

<section class="facility">
  <div class="container facility__inner">
    <div class="facility__body reveal">
      <span class="eyebrow eyebrow--light">Inside our facility</span>
      <h2>See where your products are made</h2>
      <p>Every Supra product is made on our own production lines, so we control quality from raw material to packed carton.</p>
      <ol class="qstages">
        <li><span class="qstages__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg></span><div><strong>Material sourcing</strong>Non-woven PP and HDPE from carefully selected suppliers.</div></li>
        <li><span class="qstages__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></span><div><strong>Controlled production</strong>Made on our own lines in clean production areas.</div></li>
        <li><span class="qstages__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span><div><strong>Quality checks</strong>Checked against strict quality control standards.</div></li>
        <li><span class="qstages__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></span><div><strong>Hygienic packing</strong>Packed in boxes and packs, ready for bulk dispatch.</div></li>
      </ol>
      <div class="btn-row">
        <a class="btn btn--accent" href="{{ url('about.html') }}#facility">Tour our facility <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost-light" href="{{ url('about.html') }}#quality">Quality &amp; certifications</a>
      </div>
    </div>
    <figure class="facility__art reveal">
      <img src="{{ asset('assets/img/facility-hex.png') }}" alt="Photos from the Supreme Med production facility: cleanroom garment production, a mask production line and packing" loading="lazy" width="811" height="692">
      <figcaption><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg> Photos from our production facility, Sri Lanka</figcaption>
    </figure>
  </div>
</section>

<section class="section section--muted">
  <div class="container split">
    <div class="split__media reveal">
      <img src="{{ asset('assets/img/factory-cartoon.svg') }}" alt="Cartoon of workers checking face masks on a production line" loading="lazy">
      <div class="split__badge"><strong>15<span>+</span></strong><small>Years of manufacturing<br>excellence</small></div>
    </div>
    <div class="split__body reveal">
      <span class="eyebrow">About Supreme Med</span>
      <h2>Manufacturing since 2011</h2>
      <p class="lead">Supra's disposable range delivers reliable, hygienic protection for healthcare, food service and industry.</p>
      <p>From our factory in Kottawa, Sri Lanka, we supply hospitals, clinics, distributors and the Sri Lankan government. Because you buy direct from the manufacturer, you get certified quality at competitive prices.</p>
      <ul class="checklist">
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Carefully sourced materials</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Strict quality control</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Direct factory pricing</li>
        <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Resilient local supply chain</li>
      </ul>
      <div class="btn-row">
        <a class="btn btn--primary" href="{{ url('about.html') }}">About Us <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost" href="{{ url('about.html') }}#quality">Our certifications</a>
      </div>
    </div>
  </div>
</section>

<section class="section section--waves">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Why Supra</span>
        <h2>Buy direct from the manufacturer</h2>
      </div>
    </div>
    <blockquote class="pledge reveal">
      <p>We are dedicated to providing our customers with the best products and services to ensure their safety and comfort.</p>
      <footer><img src="{{ asset('assets/img/logo-icon.png') }}" alt=""><div><strong>Supreme Med (Pvt) Ltd</strong><span>Our commitment to every customer</span></div></footer>
    </blockquote>
    <div class="features">
      <div class="feature reveal"><span class="feature__num">01</span><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg></div><h3>Certified quality</h3><p>ISO 9001, ISO 13485 and GMP certified, with strict quality control at every stage of production.</p></div>
      <div class="feature reveal"><span class="feature__num">02</span><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r="1"/></svg></div><h3>Factory pricing</h3><p>No middlemen. You buy straight from our production lines at competitive bulk rates.</p></div>
      <div class="feature reveal"><span class="feature__num">03</span><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg></div><h3>Reliable supply</h3><p>Steady local production helps you avoid stock-outs and reduce inventory risk.</p></div>
      <div class="feature reveal"><span class="feature__num">04</span><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><h3>Responsive service</h3><p>A dedicated team for quotations, order follow-up and after-sales support.</p></div>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container b2b">
    <div class="b2b__main reveal">
      <span class="eyebrow">Buying with Supra</span>
      <h2>Simple, transparent bulk ordering</h2>
      <p class="lead">Distributors, hospitals and government buyers order directly from our factory. Here is how it works.</p>
      <ol class="mini-steps">
        <li><span>1</span><div><strong>Send your inquiry</strong>Tell us which products and quantities you need, and where to deliver them.</div></li>
        <li><span>2</span><div><strong>Get a written quotation</strong>We send you clear pricing, packing details and lead times.</div></li>
        <li><span>3</span><div><strong>Confirm the specifications</strong>We agree on materials, colours and packing with you before production starts.</div></li>
        <li><span>4</span><div><strong>Production &amp; dispatch</strong>Your order is made and quality-checked in Kottawa, then packed and shipped.</div></li>
      </ol>
      <div class="btn-row">
        <a class="btn btn--primary" href="{{ url('wholesale.html') }}">Wholesale information <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
        <a class="btn btn--ghost" href="{{ url('wholesale.html') }}#faq">Buyer FAQ</a>
      </div>
    </div>
    <aside class="factsheet reveal" aria-label="Company credentials">
      <div class="factsheet__head">
        <img src="{{ asset('assets/img/logo-icon.png') }}" alt="">
        <div><strong>Supreme Med (Pvt) Ltd</strong><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Manufacturer · Sri Lanka</span></div>
      </div>
      <dl class="factsheet__list">
        <div><dt>Business type</dt><dd>Manufacturer &amp; supplier</dd></div>
        <div><dt>Established</dt><dd>2011</dd></div>
        <div><dt>Brand</dt><dd>Supra</dd></div>
        <div><dt>Certifications</dt><dd>ISO 9001 · ISO 13485 · GMP</dd></div>
        <div><dt>Main customers</dt><dd>Healthcare facilities, Sri Lankan government</dd></div>
        <div><dt>Factory</dt><dd>Kottawa, Sri Lanka</dd></div>
      </dl>
      <div class="factsheet__foot">
        <a class="btn btn--accent btn--block" href="{{ $site->catalogueUrl() }}" download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Download catalogue (PDF)</a>
        <a class="factsheet__link" href="https://www.tradewheel.com/co/suprememed-1803528" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg> See our profile on TradeWheel <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></a>
      </div>
    </aside>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Industries we serve</span>
        <h2>Protection wherever hygiene matters</h2>
      </div>
    </div>
    <div class="industries">
      <a class="ind reveal" href="{{ url('industries.html') }}#hospitals"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg><strong>Hospitals &amp; clinics</strong><span>Wards, theatres, outpatient and dental care</span></a>
      <a class="ind reveal" href="{{ url('industries.html') }}#care"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg><strong>Nursing homes</strong><span>Elderly care homes and community carers</span></a>
      <a class="ind reveal" href="{{ url('industries.html') }}#food"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 3 2h3Zm0 0v7"/></svg><strong>Food processing</strong><span>Production lines, kitchens and catering</span></a>
      <a class="ind reveal" href="{{ url('industries.html') }}#labs"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg><strong>Labs &amp; pharma</strong><span>Laboratories and pharmaceutical facilities</span></a>
      <a class="ind reveal" href="{{ url('industries.html') }}#manufacturing"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg><strong>Manufacturing</strong><span>Cleanrooms, electronics and assembly</span></a>
      <a class="ind reveal" href="{{ url('industries.html') }}#salons"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="6" r="3"/><path d="M8.12 8.12 12 12"/><path d="M20 4 8.12 15.88"/><circle cx="6" cy="18" r="3"/><path d="M14.8 14.8 20 20"/></svg><strong>Beauty &amp; salons</strong><span>Salons, spas and cosmetic clinics</span></a>
      <a class="ind reveal" href="{{ url('industries.html') }}#government"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="M12 2 20 7H4z"/></svg><strong>Government</strong><span>Public institutions and tenders</span></a>
      <a class="ind ind--cta reveal" href="{{ url('industries.html') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg><strong>Product kits by industry</strong><span>See what each sector orders →</span></a>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container faq-preview">
    <div class="faq-preview__intro reveal">
      <span class="eyebrow">Buyer questions</span>
      <h2>Before you order</h2>
      <p>Quick answers for procurement teams, distributors and first-time buyers.</p>
      <a class="btn btn--ghost" href="{{ url('wholesale.html') }}#faq">All buyer FAQs <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
      <div class="faq-preview__help"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg><span><strong>Still have a question?</strong><a href="{{ $site->telUrl() }}">{{ $site->get('phone') }}</a> · <a href="mailto:{{ $site->get('email') }}">{{ $site->get('email') }}</a></span></div>
    </div>
    <div class="faq reveal">
      @foreach ($faqs as $faq)
      <details class="faq__item" @if ($loop->first) open @endif><summary>{{ $faq->question }}<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><div class="faq__a">{!! $faq->answerHtml() !!}</div></details>
      @endforeach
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
