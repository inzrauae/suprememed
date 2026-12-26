@extends('layouts.site', ['path' => $post->path(), 'ogType' => 'article', 'ogImage' => $post->image ? $post->image.'.webp' : null])
@section('title'){{ $post->title }} | Supra by Supreme Med
@endsection
@section('description'){{ $post->excerpt }}
@endsection
@push('head')
@unless ($post->isLive())<meta name="robots" content="noindex">@endunless
@include('partials.json-ld', ['data' => $schema->article($post)])
@endpush
@section('content')
@unless ($post->isLive())<div class="post-draft" role="status">{{ $post->status() }}: only administrators can see this page.</div>@endunless
<article>
  <header class="page-hero">
    <div class="container">
      <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><a href="{{ url('blog.html') }}">Blog</a></nav>
      <h1 class="post-title">{{ $post->title }}</h1>
      <p><time datetime="{{ $post->published_on->format('Y-m-d') }}">{{ $post->published_on->format('j F Y') }}</time></p>
    </div>
  </header>
  <div class="section">
    <div class="container prose post-body">
      @if ($post->image)<img class="post-cover" src="{{ $post->imageUrl() }}" alt="">@endif
      {!! $post->bodyHtml() !!}
      <p class="btn-row post-cta"><a class="btn btn--primary" href="{{ url('contact.html') }}#quote">Request a Quote</a><a class="btn btn--ghost" href="{{ url('blog.html') }}">All articles</a></p>
    </div>
  </div>
</article>
@if ($more->isNotEmpty())
<section class="section section--muted">
  <div class="container">
    <div class="section-head"><h2>More articles</h2></div>
    <div class="post-grid">@foreach ($more as $post)@include('partials.post-card')@endforeach</div>
  </div>
</section>
@endif
@endsection
