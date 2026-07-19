<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property string|null $custom_size
 */
class Favorite extends Model
{
    use HasFactory;
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'custom_size',
    ];

    /**
     * @return BelongsTo<User, Favorite>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Product, Favorite>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
