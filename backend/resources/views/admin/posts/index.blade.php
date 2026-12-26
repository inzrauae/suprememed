@extends('layouts.admin')
@section('title', 'Blog')
@section('actions')<a class="btn" href="{{ route('admin.posts.create') }}">Add post</a>@endsection
@section('content')
<section class="panel">
  @if ($posts->isEmpty())
  <p class="empty">No posts yet. The Blog link appears on the website when the first post is published.</p>
  @else
  <div class="scroll"><table>
    <thead><tr><th>Post</th><th>Date</th><th>Status</th></tr></thead>
    <tbody>@foreach ($posts as $post)
      <tr><td><a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a></td><td>{{ $post->published_on->format('j M Y') }}</td><td><span @class(['badge', 'badge--won' => $post->isLive(), 'badge--contacted' => $post->status() === 'Scheduled'])>{{ $post->status() }}</span></td></tr>
    @endforeach</tbody>
  </table></div>
  {{ $posts->links() }}
  @endif
</section>
@endsection
