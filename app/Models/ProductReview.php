<?php

namespace App\Models;

use App\Http\Filters\ProductReviewFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    use WithActive;
    use WithFilterData;

    protected $table = 'product_reviews';
    protected $guarded = false;

    public static function getFilter(array $data): ProductReviewFilter
    {
        return app()->make(ProductReviewFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
