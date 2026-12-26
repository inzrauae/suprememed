@extends('layouts.auth')
@section('title', 'Log in')
@section('content')
<form method="post" action="{{ route('login') }}">@csrf
  <x-field name="email" label="Email" type="email" autocomplete="username" required autofocus />
  <x-field name="password" label="Password" type="password" autocomplete="current-password" required />
  <label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in</label>
  <button class="btn">Log in</button>
</form>
<p><a href="{{ route('password.request') }}">Forgot your password?</a></p>
@endsection
