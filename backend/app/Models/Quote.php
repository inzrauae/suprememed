<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'quoted' => 'Quoted',
        'won' => 'Won',
        'lost' => 'Lost',
        'spam' => 'Spam',
    ];

    protected $fillable = [
        'name', 'company', 'email', 'phone', 'country', 'quantity', 'message', 'products', 'channel', 'status',
    ];

    protected $attributes = ['products' => '[]', 'status' => 'new', 'channel' => 'website'];

    protected function casts(): array
    {
        return ['products' => 'array', 'notified_at' => 'datetime'];
    }

    public function notes(): HasMany
    {
        return $this->hasMany(QuoteNote::class)->latest()->latest('id');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class)->latest('id');
    }

    public function reference(): string
    {
        return 'SQ-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($filters['to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->when($filters['q'] ?? null, function ($q, $term) {
                if (preg_match('/^SQ-0*(\d+)$/i', trim($term), $m)) {
                    return $q->whereKey($m[1]);
                }

                return $q->whereAny(['name', 'company', 'email', 'phone', 'country', 'message'], 'like', '%'.$term.'%');
            });
    }
}
