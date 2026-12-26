<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Support\Site;

class PageController extends Controller
{
    public function home(Site $site)
    {
        return view('pages.home', [
            'homeCategories' => $site->categories()->sortBy('home_sort')->values(),
            'faqs' => $this->faqs()->where('show_on_home', true)->values(),
        ]);
    }

    public function products()
    {
        return view('pages.products');
    }

    public function industries()
    {
        return view('pages.industries');
    }

    public function wholesale()
    {
        return view('pages.wholesale', ['faqs' => $this->faqs()]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function sitemap(Site $site)
    {
        $pages = ['', 'products.html', 'industries.html', 'about.html', 'wholesale.html', 'privacy.html', 'contact.html'];
        $posts = Post::live()->get(['slug', 'published_on'])->map->path()->all();
        if ($posts) {
            array_push($pages, 'blog.html', ...$posts);
        }

        $urls = implode("\n", array_map(fn ($p) => '  <url><loc>'.e($site->canonical($p)).'</loc></url>', $pages));

        return response("<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n$urls\n</urlset>\n")
            ->header('Content-Type', 'application/xml');
    }

    private function faqs()
    {
        return Faq::where('is_active', true)->orderBy('sort')->orderBy('id')->get();
    }
}
