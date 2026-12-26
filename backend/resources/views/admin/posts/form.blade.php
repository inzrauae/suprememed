@extends('layouts.admin')
@section('title', $post->exists ? 'Edit post' : 'Add post')
@section('actions')
@if ($post->exists)<a class="btn btn--ghost" href="{{ url($post->path()) }}" target="_blank" rel="noopener">{{ $post->isLive() ? 'View on site' : 'Preview' }}</a>
<x-delete :action="route('admin.posts.destroy', $post)" confirm="Delete this post? This cannot be undone. To take it off the site for a while, untick Published instead." />@endif
@endsection
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
@csrf @if ($post->exists) @method('put') @endif
<div class="cols">
  <section class="panel">
    <x-field name="title" label="Title" :value="$post->title" maxlength="160" required />
    <div class="row" id="tools" role="toolbar" aria-label="Text formatting" style="margin-bottom:12px">
      <button type="button" class="btn btn--ghost" data-line="## ">Heading</button>
      <button type="button" class="btn btn--ghost" data-wrap="**">Bold</button>
      <button type="button" class="btn btn--ghost" data-line="- ">List</button>
      <button type="button" class="btn btn--ghost" data-link>Link</button>
    </div>
    <x-field name="body" label="Article" rows="20" :value="$post->body" hint="Leave an empty line between paragraphs. Select text and use the buttons above to format it." required />
    <button class="btn">Save post</button>
  </section>
  <section class="panel">
    <h2>Publishing</h2>
    <x-toggle name="is_published" label="Published" :checked="$post->is_published" />
    <x-field name="published_on" label="Date" type="date" :value="$post->published_on->format('Y-m-d')" hint="With a future date, the post appears on that day." required />
    <x-field name="excerpt" label="Short summary" rows="4" :value="$post->excerpt" maxlength="300" hint="Shown on the blog page and in search results. Leave empty to use the start of the article." />
    <h2>Cover photo</h2>
    @if ($post->image)<p><img src="{{ $post->imageUrl('-sm') }}" alt="" style="max-width:100%;border-radius:10px"></p>
    <x-toggle name="remove_photo" label="Remove photo" />@endif
    <x-field name="photo" label="{{ $post->image ? 'Replace photo' : 'Upload photo' }}" type="file" accept="image/jpeg,image/png,image/webp" hint="Optional. Wide JPG, PNG or WebP, up to 8 MB." />
  </section>
</div>
</form>
@endsection
@push('scripts')
<script>
document.getElementById('tools').addEventListener('click', function (e) {
  var b = e.target.closest('button'), t = document.getElementById('f-body');
  if (!b) return;
  var start = t.selectionStart, end = t.selectionEnd, text = t.value.slice(start, end), out;
  if (b.dataset.wrap) out = b.dataset.wrap + (text || 'text') + b.dataset.wrap;
  else if (b.dataset.line) {
    start = t.value.lastIndexOf('\n', start - 1) + 1;
    out = (t.value.slice(start, end) || 'Text').split('\n').map(function (l) { return l ? b.dataset.line + l : l; }).join('\n');
    // Headings and lists need an empty line before them.
    if (start > 0 && t.value.slice(start - 2, start) !== '\n\n') out = '\n' + out;
  } else {
    var url = prompt('Link address', 'https://');
    if (!url) return;
    out = '[' + (text || 'link text') + '](' + url.trim() + ')';
  }
  t.focus();
  t.setRangeText(out, start, end, 'end');
});
</script>
@endpush
