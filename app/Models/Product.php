<?php

namespace App\Models;

use App\Http\Filters\ProductFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithBoolean;
use App\Models\Traits\WithFilterData;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use WithActive;
    use WithBoolean;
    use WithFilterData;

    protected $table = 'products';
    protected $guarded = false;
    private ?ProductService $productService = null;

    public function initProductService(): void
    {
        $this->productService = new ProductService($this);
    }

    public function getProductService(): ProductService
    {
        if ($this->productService === null) {
            $this->initProductService();
        }
        return $this->productService;
    }

    public static function getFilter(array $data): ProductFilter
    {
        return app()->make(ProductFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tags', 'product_id', 'tag_id');
    }

    public function getTagIdsAttribute(): array
    {
        $tagIds = [];
        foreach ($this->tags as $tag) {
            $tagIds[] = $tag->id;
        }
        return $tagIds;
    }

    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class, 'color_products', 'product_id', 'color_id');
    }

    public function getColorIdsAttribute(): array
    {
        $colorIds = [];
        foreach ($this->colors as $color) {
            $colorIds[] = $color->id;
        }
        return $colorIds;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getProductService()->getImageUrl($this->preview_image);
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

    public function activeProductReviews(): HasMany
    {
        return $this->hasMany(
            ProductReview::class,
            'product_id',
            'id'
        )->where([
            ProductService::getIsActiveCondition(),
        ]);
    }

    public function getAverageRatingAttribute(): float
    {
        $ratingSum = 0;
        $ratingCount = 0;
        foreach ($this->activeProductReviews as $productReview) {
            $ratingSum += $productReview->rating;
            ++$ratingCount;
        }
        return $ratingCount > 0 ? round($ratingSum / $ratingCount, 2) : 0;
    }

    public function getNewTitleAttribute(): string
    {
        return $this->getBooleanTitle($this->new);
    }

    public function getHitTitleAttribute(): string
    {
        return $this->getBooleanTitle($this->hit);
    }

    public function getPrintPriceAttribute(): string
    {
        return $this->price ? $this->getProductService()->getPrintPrice($this->price) : '';
    }

    public function getPrintOldPriceAttribute(): string
    {
        return $this->old_price ? $this->getProductService()->getPrintPrice($this->old_price) : '';
    }

    public function getSaleAttribute(): int
    {
        return $this->getProductService()->getSale();
    }

    public function getPrintSaleAttribute(): ?string
    {
        return $this->getProductService()->getPrintSale();
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }
}
