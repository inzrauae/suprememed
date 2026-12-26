<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Gate;

class BlogController extends Controller
{
    public function index()
    {
        return view('pages.blog', ['posts' => Post::live()->paginate(9)]);
    }

    public function show(Post $post)
    {
        // Administrators can preview drafts and scheduled posts.
        abort_unless($post->isLive() || Gate::allows('manage'), 404);

        return view('pages.post', ['post' => $post, 'more' => Post::live()->whereKeyNot($post->id)->limit(3)->get()]);
    }
}
