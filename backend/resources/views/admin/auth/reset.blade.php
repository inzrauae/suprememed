@extends('layouts.auth')
@section('title', 'Choose a new password')
@section('content')
<form method="post" action="{{ route('password.update') }}">@csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <x-field name="email" label="Email" type="email" :value="$email" autocomplete="username" required />
  <x-field name="password" label="New password" type="password" hint="At least 10 characters." autocomplete="new-password" required />
  <x-field name="password_confirmation" label="Repeat new password" type="password" autocomplete="new-password" required />
  <button class="btn">Change password</button>
</form>
@endsection
