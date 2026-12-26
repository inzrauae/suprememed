@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<form class="panel" method="post" enctype="multipart/form-data" action="{{ route('admin.settings') }}">@csrf @method('put')
  <h2>Contact details on the site</h2>
  <div class="grid2">
    <x-field name="phone" label="Phone" :value="$site->get('phone')" required />
    <x-field name="whatsapp" label="WhatsApp" :value="$site->get('whatsapp')" required />
    <x-field name="email" label="Public email" type="email" :value="$site->get('email')" required />
  </div>
  <div class="grid2">
    <x-field name="office_address" label="Office address" :value="$site->get('office_address')" required />
    <x-field name="factory_address" label="Factory address" :value="$site->get('factory_address')" hint="Also sets the map on the contact page." required />
  </div>
  <h2>Quote requests</h2>
  <x-field name="notify_email" label="Send new requests to" type="email" :value="$site->get('notify_email')" required />
  <x-toggle name="send_acknowledgement" label="Email the buyer to confirm we received their request" :checked="(bool) $site->get('send_acknowledgement')" />
  <h2>Product catalogue</h2>
  <p><a href="{{ $site->catalogueUrl() }}" target="_blank" rel="noopener">Current catalogue (PDF)</a></p>
  <x-field name="catalogue" label="Replace catalogue" type="file" accept="application/pdf" hint="PDF up to 20 MB. Check each product's PDF page number after replacing it." />
  <button class="btn">Save settings</button>
</form>
<form class="panel" method="post" action="{{ route('admin.settings.mail') }}">@csrf
  <h2>Test email</h2>
  <p>Sends a test to {{ $site->get('notify_email') }} using the mail settings in the .env file.</p>
  <button class="btn btn--ghost">Send test email</button>
</form>
@endsection
