<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'slug', 'name', 'code', 'tag', 'tag_accent', 'description', 'image', 'features', 'specs',
        'colours', 'material', 'thickness', 'packing', 'catalogue_page', 'sort', 'is_active',
    ];

    protected $attributes = ['features' => '[]', 'specs' => '[]', 'colours' => '[]'];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'specs' => 'array',
            'colours' => 'array',
            'tag_accent' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** `image` holds the path without size or extension; three sizes exist: '' (large), '-sm' and '-xs'. */
    public function imageUrl(string $size = ''): string
    {
        return $this->image ? asset($this->image.$size.'.webp') : asset('assets/img/logo-icon.webp');
    }
}
