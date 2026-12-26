@extends('layouts.site', ['path' => 'contact.html'])
@section('title')Contact &amp; Request a Quote | Supreme Med (Pvt) Ltd – Supra
@endsection
@section('description')Contact Supreme Med (Pvt) Ltd for bulk quotations on Supra disposable protective wear. Call {{ $site->get('phone') }}, WhatsApp {{ $site->get('whatsapp') }} or email {{ $site->get('email') }}.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->breadcrumbs('Contact', 'contact.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Contact</span></nav>
    <span class="eyebrow">Contact us</span>
    <h1>Let's talk supply<span class="accent">.</span></h1>
    <p>For inquiries and quotations, call, WhatsApp or email our team, or send the quote form below.</p>
  </div>
</section>
<section class="quick quick--page" aria-label="Quick actions">
  <div class="container quick__grid">
    <a href="{{ $site->telUrl() }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>Call</span></a>
    <a href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener"><svg class="" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg><span>WhatsApp</span></a>
    <a href="mailto:{{ $site->get('email') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg><span>Email</span></a>
    <a href="{{ $site->mapUrl('factory_address') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg><span>Directions</span></a>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-side">
      <span class="eyebrow">Get in touch</span>
      <h2>Speak to our sales team</h2>
      <p>We supply hospitals, distributors, businesses and government buyers. Reach us directly:</p>
      <ul class="contact-list">
        <li><a class="contact-row" href="{{ $site->telUrl() }}"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div><div><small>Phone</small><strong>{{ $site->get('phone') }}</strong></div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></li>
        <li><a class="contact-row" href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener"><div class="feature__icon"><svg class="" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg></div><div><small>WhatsApp</small><strong>{{ $site->get('whatsapp') }}</strong></div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></li>
        <li><a class="contact-row" href="mailto:{{ $site->get('email') }}"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></div><div><small>Inquiries &amp; quotations</small><strong>{{ $site->get('email') }}</strong></div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></li>
        <li><div class="contact-row"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg></div><div><small>Office</small><strong>{{ $site->get('office_address') }}</strong></div></div></li>
        <li><div class="contact-row"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg></div><div><small>Factory</small><strong>{{ $site->get('factory_address') }}</strong></div></div></li>
        <li><a class="contact-row" href="https://www.tradewheel.com/co/suprememed-1803528" target="_blank" rel="noopener"><div class="feature__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></div><div><small>B2B marketplace</small><strong>TradeWheel profile</strong></div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></li>
      </ul>
      <div class="next">
        <h3>What happens next?</h3>
        <ol>
          <li><span>1</span>Our sales team reviews your request.</li>
          <li><span>2</span>We reply with a written quotation covering pricing, packing and lead time.</li>
          <li><span>3</span>We confirm specifications with you before production.</li>
        </ol>
      </div>
    </div>

    <div class="form-card" id="quote">
      <span class="eyebrow">Request a quote</span>
      <h2>Get bulk pricing</h2>
      <p>Fill in what you need and send it to our sales team, or continue on WhatsApp. We'll reply with pricing and lead times.</p>
      <form id="quote-form" method="post" action="{{ route('quote.store') }}" data-whatsapp="{{ $site->digits('whatsapp') }}" novalidate>
        @csrf
        <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Leave this empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
          <div class="field"><label for="f-name">Full name <span class="req">*</span></label><input id="f-name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
          <div class="field"><label for="f-company">Company / organisation</label><input id="f-company" name="company" value="{{ old('company') }}" autocomplete="organization"></div>
          <div class="field"><label for="f-email">Email <span class="req">*</span></label><input id="f-email" name="email" value="{{ old('email') }}" type="email" autocomplete="email" required></div>
          <div class="field"><label for="f-phone">Phone / WhatsApp</label><input id="f-phone" name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel"></div>
          <div class="field"><label for="f-country">Country</label><input id="f-country" name="country" value="{{ old('country') }}" autocomplete="country-name" placeholder="e.g. Sri Lanka"></div>
          <div class="field"><label for="f-qty">Estimated quantity</label><input id="f-qty" name="quantity" value="{{ old('quantity') }}" placeholder="e.g. 500 boxes / month"></div>
          <fieldset class="field field--full">
            <legend>Products of interest</legend>
            <div class="checks">@foreach ($site->categories()->flatMap->activeProducts as $p)<label class="check"><input type="checkbox" name="products[]" value="{{ $p->slug }}" data-label="{{ $p->name }}" @checked(in_array($p->slug, old('products', explode(',', (string) request()->string('product')))))> {{ $p->name }}</label>@endforeach</div>
          </fieldset>
          <div class="field field--full"><label for="f-msg">Additional details</label><textarea id="f-msg" name="message" placeholder="Sizes, colours, delivery location, timeline…">{{ old('message') }}</textarea></div>
        </div>
        <p class="form-error" role="alert" @if ($errors->any()) style="display:block" @endif>{{ $errors->first() }}</p>
        <p class="form-success" role="status" @if (! session('quote_sent')) hidden @endif>{{ session('quote_sent') }}</p>
        <div class="form-actions">
          <button class="btn btn--primary" type="submit" name="via" value="website"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg> Send Request</button>
          <button class="btn btn--wa" type="submit" name="via" value="whatsapp"><svg class="" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg> Send via WhatsApp</button>
        </div>
        <p class="form-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Your request goes to our sales team. If you choose WhatsApp, a copy is saved with us as well. We only use your details to answer your inquiry. See our <a href="{{ url('privacy.html') }}">privacy policy</a>.</p>
      </form>
    </div>
  </div>
</section>

<section class="section section--muted">
  <div class="container">
    <div class="section-head">
      <div><span class="eyebrow">Find our factory</span><h2>Kottawa, Sri Lanka</h2></div>
      <a class="btn btn--ghost" href="{{ $site->mapUrl('factory_address') }}" target="_blank" rel="noopener">Open in Google Maps <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
    </div>
    <div class="map"><iframe title="Map of the Supreme Med factory, 38/2 Athurugiriya Road, Kottawa" src="https://www.google.com/maps?q={{ urlencode($site->get('factory_address')) }}&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
  </div>
</section>
@endsection
