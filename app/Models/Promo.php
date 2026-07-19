<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title_ar
 * @property string $title_en
 * @property string|null $body_ar
 * @property string|null $body_en
 * @property string|null $image
 * @property bool $active
 * @property Carbon|null $published_at
 */
class Promo extends Model
{
    use HasFactory;
    use HasFactory;

    protected $fillable = [
        'title_ar',
        'title_en',
        'body_ar',
        'body_en',
        'image',
        'active',
        'published_at',
    ];

    protected $casts = [
        'active' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Get the localized title based on the current application locale.
     */
    public function getTitleAttribute(): string
    {
        return $this->{'title_'.app()->getLocale()} ?? $this->title_en;
    }

    /**
     * Get the localized body based on the current application locale.
     */
    public function getBodyAttribute(): string
    {
        return $this->{'body_'.app()->getLocale()} ?? $this->body_en ?? '';
    }

    /**
     * Scope a query to only include active promos.
     *
     * @param  Builder<Promo>  $query
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
