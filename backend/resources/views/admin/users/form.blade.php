@extends('layouts.admin')
@section('title', $user->exists ? $user->name : 'Add user')
@section('content')
<form class="panel" method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
  @csrf @if ($user->exists) @method('put') @endif
  <div class="grid2">
    <x-field name="name" label="Name" :value="$user->name" required />
    <x-field name="email" label="Email" type="email" :value="$user->email" required />
    <x-field name="role" label="Role" :value="$user->role" :options="\App\Models\User::ROLES" hint="Sales staff can only work with quotes." />
  </div>
  <div class="grid2">
    <x-field name="password" label="Password" type="password" :hint="$user->exists ? 'Leave empty to keep the current one.' : 'At least 10 characters.'" autocomplete="new-password" />
    <x-field name="password_confirmation" label="Repeat password" type="password" autocomplete="new-password" />
  </div>
  <button class="btn">Save user</button>
</form>
@endsection
