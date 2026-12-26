<!DOCTYPE html>
<html lang="en">
<head>@include('admin.head')</head>
<body>
<div class="shell">
  <aside class="side">
    <a class="side__brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/img/logo-icon-white.png') }}" alt=""> Supra Admin</a>
    <nav aria-label="Admin">
      @php($newQuotes = \App\Models\Quote::where('status', 'new')->count())
      <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
      <a href="{{ route('admin.quotes.index') }}" @class(['is-active' => request()->routeIs('admin.quotes.*', 'admin.quotations.*')])>Quotes @if ($newQuotes)<span class="count">{{ $newQuotes }}</span>@endif</a>
      <a href="{{ route('admin.invoices.index') }}" @class(['is-active' => request()->routeIs('admin.invoices.*')])>Invoices</a>
      @can('manage')
        @foreach (['products' => 'Products', 'categories' => 'Categories', 'posts' => 'Blog', 'faqs' => 'FAQs', 'users' => 'Users'] as $key => $text)
          <a href="{{ route("admin.$key.index") }}" @class(['is-active' => request()->routeIs("admin.$key.*")])>{{ $text }}</a>
        @endforeach
        <a href="{{ route('admin.settings') }}" @class(['is-active' => request()->routeIs('admin.settings')])>Settings</a>
      @endcan
    </nav>
    <div class="side__foot">
      <a href="{{ url('/') }}" target="_blank" rel="noopener">View website</a>
      <a href="{{ route('admin.account') }}">My account</a>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button>Log out</button></form>
    </div>
  </aside>
  <main class="main">
    @if (session('status'))<div class="flash" role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="flash flash--bad" role="alert">{{ $errors->first() }}</div>@endif
    <div class="head"><h1>@yield('title')</h1><div class="row">@yield('actions')</div></div>
    @yield('content')
  </main>
</div>
<script>
document.addEventListener('submit', function (e) {
  var q = e.target.getAttribute('data-confirm');
  if (q && !confirm(q)) e.preventDefault();
});
</script>
@stack('scripts')
</body>
</html>
