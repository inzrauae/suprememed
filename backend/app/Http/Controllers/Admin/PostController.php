<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct(private ProductImage $images) {}

    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::latest('published_on')->latest('id')->paginate(25)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['published_on' => today(), 'is_published' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['slug'] = Post::slugFor($data['title']);
        if ($request->hasFile('photo')) {
            $data['image'] = $this->images->store($request->file('photo'), $data['slug'], 'blog');
        }
        $post = Post::create($data);

        return redirect()->route('admin.posts.edit', $post)->with('status', 'Post saved. Status: '.$post->status().'.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->data($request);
        $old = $post->image;
        if ($request->hasFile('photo')) {
            $data['image'] = $this->images->store($request->file('photo'), $post->slug, 'blog');
        } elseif ($request->boolean('remove_photo')) {
            $data['image'] = null;
        }
        $post->update($data);
        if ($post->image !== $old) {
            $this->images->delete($old);
        }

        return redirect()->route('admin.posts.edit', $post)->with('status', 'Post saved. Status: '.$post->status().'.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        $this->images->delete($post->image);

        return redirect()->route('admin.posts.index')->with('status', 'Post deleted.');
    }

    private function data(Request $request): array
    {
        $data = Arr::except($request->validate([
            'title' => ['required', 'string', 'max:160'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:50000'],
            'published_on' => ['required', 'date'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]), 'photo') + ['is_published' => $request->boolean('is_published')];

        // The summary is used on the blog page and by search engines, so there is always one.
        if (blank($data['excerpt'] ?? null)) {
            $text = html_entity_decode(strip_tags(Str::markdown($data['body'], ['html_input' => 'strip'])), ENT_QUOTES);
            $data['excerpt'] = Str::limit(Str::squish($text), 157) ?: $data['title'];
        }

        return $data;
    }
}
