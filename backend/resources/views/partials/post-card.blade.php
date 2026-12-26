<a class="post-card" href="{{ url($post->path()) }}">
  @if ($post->image)<img src="{{ $post->imageUrl('-sm') }}" alt="" loading="lazy">@else<span class="post-card__blank"><img src="{{ asset('assets/img/logo-icon.png') }}" alt="" loading="lazy"></span>@endif
  <span class="post-card__body">
    <time datetime="{{ $post->published_on->format('Y-m-d') }}">{{ $post->published_on->format('j F Y') }}</time>
    <strong>{{ $post->title }}</strong>
    <span>{{ $post->excerpt }}</span>
  </span>
</a>
