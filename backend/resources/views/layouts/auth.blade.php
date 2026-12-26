<!DOCTYPE html>
<html lang="en">
<head>@include('admin.head')</head>
<body class="auth">
<main class="panel">
  <img src="{{ asset('assets/img/logo-icon.png') }}" alt="Supra">
  <h1>@yield('title')</h1>
  @if (session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
  @yield('content')
</main>
</body>
</html>
