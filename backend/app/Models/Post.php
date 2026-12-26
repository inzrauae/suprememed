<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A blog article. */
class Post extends Model
{
    protected $fillable = ['slug', 'title', 'excerpt', 'body', 'image', 'is_published', 'published_on'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_on' => 'date'];
    }

    /** Posts visitors can read now, newest first. */
    public function scopeLive(Builder $query): void
    {
        $query->where('is_published', true)->whereDate('published_on', '<=', today())->latest('published_on')->latest('id');
    }

    public function isLive(): bool
    {
        return $this->is_published && $this->published_on->lte(today());
    }

    public function status(): string
    {
        return $this->isLive() ? 'Published' : ($this->is_published ? 'Scheduled' : 'Draft');
    }

    public function path(): string
    {
        return 'blog/'.$this->slug;
    }

    /** `image` holds the path without size or extension, as for products. */
    public function imageUrl(string $size = ''): ?string
    {
        return $this->image ? asset($this->image.$size.'.webp') : null;
    }

    public function bodyHtml(): string
    {
        $html = Str::markdown($this->body, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
        // The page title is the only h1.
        $html = preg_replace('#<(/?)h1>#', '<$1h2>', $html);

        // Short links such as products.html point to the site root, not to /blog/.
        return preg_replace_callback('~(<a href=")(?![a-z][a-z0-9+.-]*:|/|#|")~i', fn ($m) => $m[1].e(url('/')).'/', $html);
    }

    /** A free web address made from the title. */
    public static function slugFor(string $title): string
    {
        $base = Str::limit(Str::slug($title), 90, '') ?: 'post';
        $slug = $base = trim($base, '-');
        for ($i = 2; self::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
