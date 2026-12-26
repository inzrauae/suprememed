<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Quotation;

/** Choices for the product dropdown on invoices and quotations. */
class ProductOptions
{
    /** @return array{products: list<array{name: string, pack: string}>, used: list<array{name: string, pack: string}>} */
    public static function all(): array
    {
        $seen = [];
        $add = function (string $name, string $pack) use (&$seen): ?array {
            $key = mb_strtolower(trim($name));
            if ($key === '' || isset($seen[$key])) {
                return null;
            }
            $seen[$key] = true;

            return ['name' => $name, 'pack' => $pack];
        };

        // The pack size is known only where the packing text states it, for example "100 pcs / pack".
        $products = Product::orderBy('sort')->orderBy('id')->get(['name', 'packing'])
            ->map(fn ($p) => $add($p->name, preg_match('/^(\d+) pcs/', (string) $p->packing, $m) ? $m[1] : ''));

        // Names typed on recent documents, so they need typing only once. They never appear on the website.
        $used = Invoice::latest('id')->limit(200)->pluck('items')
            ->concat(Quotation::latest('id')->limit(200)->pluck('items'))
            ->flatten(1)
            ->map(fn ($i) => $add($i['description'], (string) ($i['pack'] ?? '')))
            ->filter()->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE);

        return ['products' => $products->filter()->values()->all(), 'used' => $used->values()->all()];
    }
}
