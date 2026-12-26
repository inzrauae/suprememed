@extends('layouts.site', ['path' => 'blog.html'.($posts->currentPage() > 1 ? '?page='.$posts->currentPage() : '')])
@section('title')Blog | Supra by Supreme Med
@endsection
@section('description')News and articles about disposable protective wear from Supreme Med (Pvt) Ltd, the manufacturer of Supra.
@endsection
@push('head')
@include('partials.json-ld', ['data' => $schema->breadcrumbs('Blog', 'blog.html')])
@endpush
@section('content')
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>Blog</span></nav>
    <span class="eyebrow">Blog</span>
    <h1>News and articles<span class="accent">.</span></h1>
    <p>Updates from Supreme Med and articles about disposable protective wear.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    @if ($posts->isEmpty())
      <p class="lead">There are no articles here yet.</p>
    @else
      <div class="post-grid">@foreach ($posts as $post)@include('partials.post-card')@endforeach</div>
      @if ($posts->hasPages())
      <nav class="post-pages" aria-label="Pages">
        @unless ($posts->onFirstPage())<a class="btn btn--ghost" href="{{ $posts->previousPageUrl() }}" rel="prev">Newer</a>@endunless
        <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
        @if ($posts->hasMorePages())<a class="btn btn--ghost" href="{{ $posts->nextPageUrl() }}" rel="next">Older</a>@endif
      </nav>
      @endif
    @endif
  </div>
</section>
@endsection
