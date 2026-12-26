@extends('layouts.auth')
@section('title', 'Set up the website')
@section('content')
@if ($problem)<div class="flash flash--bad" role="alert">{{ $problem }}</div>@endif
<p>This creates the database tables, loads the product catalogue and creates your administrator account.</p>
<form method="post" action="{{ url('setup') }}">@csrf
  <x-field name="token" label="Setup token" hint="The SETUP_TOKEN value in your .env file." autocomplete="off" required />
  <x-field name="name" label="Your name" autocomplete="name" required />
  <x-field name="email" label="Email" type="email" autocomplete="username" required />
  <x-field name="password" label="Password" type="password" hint="At least 10 characters." autocomplete="new-password" required />
  <x-field name="password_confirmation" label="Repeat password" type="password" autocomplete="new-password" required />
  <button class="btn">Install</button>
</form>
@endsection
