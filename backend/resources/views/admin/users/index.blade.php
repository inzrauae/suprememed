@extends('layouts.admin')
@section('title', 'Users')
@section('actions')<a class="btn" href="{{ route('admin.users.create') }}">Add user</a>@endsection
@section('content')
<section class="panel"><div class="scroll"><table>
  <thead><tr><th>Name</th><th>Role</th><th></th></tr></thead>
  <tbody>@foreach ($users as $user)
    <tr><td><a href="{{ route('admin.users.edit', $user) }}">{{ $user->name }}</a><small>{{ $user->email }}</small></td><td>{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</td>
    <td>@unless ($user->is(auth()->user()))<x-delete :action="route('admin.users.destroy', $user)" :confirm="'Delete '.$user->name.'? Their notes are kept.'" />@endunless</td></tr>
  @endforeach</tbody>
</table></div></section>
@endsection
