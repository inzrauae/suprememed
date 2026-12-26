@extends('layouts.admin')
@section('title', 'My account')
@section('content')
<form class="panel" method="post" action="{{ route('admin.account') }}">@csrf @method('put')
  <div class="grid2">
    <x-field name="name" label="Name" :value="auth()->user()->name" required />
    <x-field name="email" label="Email" type="email" :value="auth()->user()->email" required />
  </div>
  <div class="grid2">
    <x-field name="password" label="New password" type="password" hint="Leave empty to keep the current one." autocomplete="new-password" />
    <x-field name="password_confirmation" label="Repeat new password" type="password" autocomplete="new-password" />
  </div>
  <x-field name="current_password" label="Current password" type="password" hint="Needed to save any change." autocomplete="current-password" required />
  <button class="btn">Save account</button>
</form>
@endsection
