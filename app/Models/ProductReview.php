<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    const ACTIVE_TITLES = [
        0 => 'Не активен',
        1 => 'Активен',
    ];

    protected $table = 'product_reviews';
    protected $guarded = false;

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getActiveTitleAttribute(): string
    {
        return self::ACTIVE_TITLES[$this->active] ?? 'Не активен';
    }
}
