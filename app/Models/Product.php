<?php

namespace App\Models;

use App\Models\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use Filterable;

    protected $table = 'products';
    protected $guarded = false;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tags', 'product_id', 'tag_id');
    }

    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class, 'color_products', 'product_id', 'color_id');
    }

    public function getImageUrlAttribute(): string
    {
        return url("storage/$this->preview_image");
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function productImages(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    public function productReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class, 'product_id', 'id');
    }

    public function productActiveReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class, 'product_id', 'id')->where('active', 1);
    }

    public function getAverageRatingAttribute(): float
    {
        $ratingSum = 0;
        $ratingCount = 0;
        foreach ($this->productActiveReviews as $productReview) {
            $ratingSum += $productReview->rating;
            ++$ratingCount;
        }
        return $ratingCount > 0 ? round($ratingSum / $ratingCount, 2) : 0;
    }
}
