@php($kit = $site->categories()->flatMap->activeProducts->whereIn('slug', $slugs)->sortBy(fn ($p) => array_search($p->slug, $slugs)))
@if ($kit->isNotEmpty())
        <span class="sector__label">Recommended kit · {{ $kit->count() }} {{ Str::plural('product', $kit->count()) }}</span>
        <ul class="kit">@foreach ($kit as $p)<li><a href="{{ url('products.html') }}#{{ $p->slug }}"><img src="{{ $p->imageUrl('-xs') }}" alt="" loading="lazy" width="28" height="28">{{ $p->name }}</a></li>@endforeach</ul>
        <a class="btn btn--primary btn--sm" href="{{ url('contact.html') }}?product={{ $kit->pluck('slug')->implode(',') }}#quote">Quote this kit <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
@endif
