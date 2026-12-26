<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Throwable;

/** Company details and navigation shared by every public page. */
class Site
{
    private ?array $values = null;

    private ?Collection $categories = null;

    private ?bool $hasPosts = null;

    public function get(string $key): string
    {
        $this->values ??= $this->load();

        return (string) ($this->values[$key] ?? '');
    }

    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        $this->values = null;
    }

    public function telUrl(): string
    {
        return 'tel:+'.$this->digits('phone');
    }

    public function whatsappUrl(?string $text = null): string
    {
        return 'https://wa.me/'.$this->digits('whatsapp').($text ? '?text='.rawurlencode($text) : '');
    }

    public function mapUrl(string $key): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->get($key));
    }

    public function catalogueUrl(): string
    {
        return asset($this->get('catalogue_path'));
    }

    /** Absolute address on the live domain, whatever host served the request. */
    public function canonical(string $path = ''): string
    {
        return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }

    /** @return Collection<int, Category> Categories that have something to show, with their active products. */
    public function categories(): Collection
    {
        if ($this->categories === null) {
            try {
                $this->categories = Category::with('activeProducts')->orderBy('sort')->orderBy('id')->get()
                    ->filter(fn (Category $c) => $c->activeProducts->isNotEmpty())->values();
            } catch (Throwable $e) {
                report($e);
                $this->categories = collect();
            }
        }

        return $this->categories;
    }

    /** The blog is linked from the site once there is something to read. */
    public function hasPosts(): bool
    {
        try {
            return $this->hasPosts ??= Post::live()->exists();
        } catch (Throwable $e) {
            report($e);

            return $this->hasPosts = false;
        }
    }

    public function digits(string $key): string
    {
        return preg_replace('/\D/', '', $this->get($key));
    }

    private function load(): array
    {
        $defaults = config('supra.defaults');
        try {
            return array_merge($defaults, Setting::pluck('value', 'key')->all());
        } catch (Throwable $e) {
            // An error page must still render when the database is unavailable.
            report($e);

            return $defaults;
        }
    }
}
