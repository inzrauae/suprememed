<?php

namespace App\Support;

use App\Models\Post;
use Illuminate\Support\Collection;

/** schema.org structured data for search engines. */
class Schema
{
    public function __construct(private Site $site) {}

    public function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $this->site->canonical('#org'),
            'name' => 'Supreme Med (Pvt) Ltd',
            'alternateName' => 'Supra',
            'url' => $this->site->canonical(),
            'logo' => $this->site->canonical('assets/img/logo-full.png'),
            'foundingDate' => '2011',
            'email' => $this->site->get('email'),
            'telephone' => '+'.$this->site->digits('phone'),
            'address' => $this->address('office_address'),
            'location' => [['@type' => 'Place', 'name' => 'Factory', 'address' => $this->address('factory_address')]],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'telephone' => '+'.$this->site->digits('phone'),
                'email' => $this->site->get('email'),
            ]],
            'sameAs' => ['https://www.tradewheel.com/co/suprememed-1803528'],
        ];
    }

    public function breadcrumbs(string $name, string $path): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $this->site->canonical()],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $name, 'item' => $this->site->canonical($path)],
            ],
        ];
    }

    public function products(Collection $products): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Supra disposable protective wear',
            'itemListElement' => $products->values()->map(fn ($p, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'item' => array_filter([
                    '@type' => 'Product',
                    'name' => $p->name,
                    'url' => $this->site->canonical('products.html#'.$p->slug),
                    'image' => $p->image ? $this->site->canonical($p->image.'.webp') : null,
                    'description' => $p->description,
                    'sku' => $p->code,
                    'brand' => ['@type' => 'Brand', 'name' => 'Supra'],
                    'manufacturer' => ['@id' => $this->site->canonical('#org')],
                    'material' => $p->material,
                    'additionalProperty' => $p->thickness
                        ? ['@type' => 'PropertyValue', 'name' => 'Thickness', 'value' => $p->thickness] : null,
                ]),
            ])->all(),
        ];
    }

    public function article(Post $post): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'image' => $post->image ? $this->site->canonical($post->image.'.webp') : null,
            'datePublished' => $post->published_on->format('Y-m-d'),
            'dateModified' => $post->updated_at->toIso8601String(),
            'mainEntityOfPage' => $this->site->canonical($post->path()),
            'author' => ['@id' => $this->site->canonical('#org')],
            'publisher' => ['@id' => $this->site->canonical('#org')],
        ]);
    }

    public function faqs(Collection $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => html_entity_decode(trim(strip_tags($f->answerHtml())), ENT_QUOTES)],
            ])->values()->all(),
        ];
    }

    private function address(string $key): array
    {
        $parts = array_map('trim', explode(',', $this->site->get($key)));
        array_pop($parts); // country
        $locality = array_pop($parts);

        return array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => implode(', ', $parts),
            'addressLocality' => $locality,
            'addressCountry' => 'LK',
        ]);
    }
}
