<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Size extends Model
{
    use HasFactory;

    protected $fillable = ['label', 'width_cm', 'height_cm', 'price_modifier', 'is_default'];

    protected $casts = [
        'width_cm' => 'integer',
        'height_cm' => 'integer',
        'price_modifier' => 'decimal:2',
        'is_default' => 'boolean',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_size');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('width_cm')->orderBy('height_cm');
    }
}
