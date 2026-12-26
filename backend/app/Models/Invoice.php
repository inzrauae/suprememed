<?php

namespace App\Models;

use App\Support\Words;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A priced offer prepared by the team in answer to a quote request. */
class Invoice extends Model
{
    public const CURRENCIES = ['LKR' => 'Rs.', 'USD' => 'US$'];

    protected $fillable = [
        'issued_on', 'delivery_on', 'po_number', 'place_of_supply', 'customer_name', 'customer_tin', 'customer_address', 'customer_phone',
        'currency', 'items', 'vat_rate', 'payment_terms', 'delivery', 'notes',
    ];

    protected $attributes = ['items' => '[]', 'currency' => 'LKR'];

    protected function casts(): array
    {
        return ['items' => 'array', 'issued_on' => 'date', 'delivery_on' => 'date', 'vat_rate' => 'float'];
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Same pattern as the company's tax invoice numbers, for example 26DEC_SMP_000027. */
    public function number(): string
    {
        return strtoupper($this->created_at->format('yM')).'_SMP_'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    // Money is added up in whole cents so totals never drift.

    public static function lineCents(array $item): int
    {
        return (int) $item['qty'] * (int) round($item['price'] * 100);
    }

    public function subtotalCents(): int
    {
        return array_sum(array_map(self::lineCents(...), $this->items));
    }

    public function vatCents(): int
    {
        return (int) round($this->subtotalCents() * $this->vat_rate / 100);
    }

    public function totalCents(): int
    {
        return $this->subtotalCents() + $this->vatCents();
    }

    public function totalInWords(): string
    {
        return Words::money($this->totalCents());
    }

    public static function money(int $cents): string
    {
        return number_format($cents / 100, 2);
    }
}
