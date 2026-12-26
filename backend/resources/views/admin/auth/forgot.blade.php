@extends('layouts.auth')
@section('title', 'Reset your password')
@section('content')
<form method="post" action="{{ route('password.request') }}">@csrf
  <x-field name="email" label="Email" type="email" autocomplete="username" required autofocus />
  <button class="btn">Send reset link</button>
</form>
<p><a href="{{ route('login') }}">Back to log in</a></p>
@endsection
