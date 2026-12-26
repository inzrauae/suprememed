@extends('layouts.site', ['path' => 'privacy.html'])
@section('title')Privacy Policy | Supreme Med (Pvt) Ltd – Supra
@endsection
@section('description')How Supreme Med (Pvt) Ltd handles information collected through this website and through inquiries.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->breadcrumbs('Privacy Policy', 'privacy.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Privacy policy</span></nav>
    <span class="eyebrow">Legal</span>
    <h1>Privacy policy<span class="accent">.</span></h1>
    <p>How Supreme Med (Pvt) Ltd handles information when you use this website or contact us. Last updated 26 December 2026.</p>
  </div>
</section>
<section class="section">
  <div class="container prose">
    <h2>Who we are</h2>
    <p>This website is operated by Supreme Med (Pvt) Ltd ("Supreme Med", "we", "us"), the manufacturer of Supra disposable protective wear. Office: {{ $site->get('office_address') }}. Factory: {{ $site->get('factory_address') }}. Email: <a href="mailto:{{ $site->get('email') }}">{{ $site->get('email') }}</a>.</p>

    <h2>Information we collect</h2>
    <p>When you send the quote form, we store the details you enter, such as your name, company, email, phone number, country and product requirements, and email them to our sales team. If you choose WhatsApp, we store the same details and your request also opens in WhatsApp, ready for you to send. You do not need an account to use this website.</p>
    <p>We also receive the information in any email, phone call or WhatsApp message you send us directly.</p>

    <h2>How we use it</h2>
    <ul>
      <li>To answer your inquiry and prepare quotations.</li>
      <li>To process, deliver and follow up on orders.</li>
      <li>To keep records of our business dealings with you.</li>
    </ul>
    <p>We do not sell your information, and we do not use it for unrelated marketing without your permission.</p>

    <h2>Third-party services</h2>
    <p>Some features of this site rely on other services, which have their own privacy policies:</p>
    <ul>
      <li><strong>Google Fonts</strong> loads the typeface used on this site.</li>
      <li><strong>Google Maps</strong> shows the map on our contact page.</li>
      <li><strong>WhatsApp</strong> is used if you choose to contact us through it.</li>
      <li>Your <strong>email provider</strong> handles any email you send us.</li>
    </ul>
    <p>Our web host may keep standard server logs, such as IP addresses and pages visited, for security and maintenance.</p>

    <h2>Cookies</h2>
    <p>We do not set advertising or tracking cookies. This site sets two essential cookies that keep the quote form secure; they expire a few hours after your visit. Third-party services such as Google Maps may set their own cookies when you use them.</p>

    <h2>Keeping and protecting information</h2>
    <p>We keep inquiry and order information only as long as we need it for the purposes above, or as required by law, and we take reasonable steps to protect it.</p>

    <h2>Your choices</h2>
    <p>You can ask us to show, correct or delete the personal information we hold about you by emailing <a href="mailto:{{ $site->get('email') }}">{{ $site->get('email') }}</a>.</p>

    <h2>Changes</h2>
    <p>We may update this policy from time to time. The date at the top shows when it was last changed.</p>
  </div>
</section>
@endsection
