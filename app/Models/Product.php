<?php

namespace App\Models;

use App\Http\Filters\ProductFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithBoolean;
use App\Models\Traits\WithFilterData;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    use HasFactory;
    use WithActive;
    use WithBoolean;
    use WithFilterData;

    const ENTITY_NAME = 'product';
    const AVAILABLE_SORTS = [
        'id',
        'title',
        'sku',
        'price',
        'old_price',
        'count',
        'category_id',
        'active',
        'sort',
        'created_at',
        'updated_at',
    ];
    protected $table = 'products';
    protected $guarded = false;
    private ?ProductService $productService = null;
    private ?ProductService $emptyProductService = null;

    public function initService(): void
    {
        $this->productService = new ProductService($this);
    }

    public function getService(): ProductService
    {
        if ($this->productService === null) {
            $this->initService();
        }
        return $this->productService;
    }

    public function initEmptyService(): void
    {
        $this->emptyProductService = new ProductService();
    }

    public function getEmptyService(): ProductService
    {
        if ($this->emptyProductService === null) {
            $this->initEmptyService();
        }
        return $this->emptyProductService;
    }

    public static function getFilter(array $data): ProductFilter
    {
        return app()->make(ProductFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCategory(): ?Category
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getCategoryCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->category;
            }
        );
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tags', 'product_id', 'tag_id');
    }

    public function getTags(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getTagsCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->tags;
            }
        );
    }

    public function getTagIds(): array
    {
        $tagIds = [];
        foreach ($this->getTags() as $tag) {
            $tagIds[] = $tag->id;
        }
        return $tagIds;
    }

    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class, 'color_products', 'product_id', 'color_id');
    }

    public function getColors(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getColorsCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->colors;
            }
        );
    }

    public function getColorIds(): array
    {
        $colorIds = [];
        foreach ($this->getColors() as $color) {
            $colorIds[] = $color->id;
        }
        return $colorIds;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getService()->getImageUrl($this->preview_image);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function getGroup(): ?Group
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getGroupCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->group;
            }
        );
    }

    public function productImages(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    public function getProductImages(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getImagesCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->productImages;
            }
        );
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
            $this->getEmptyService()->getIsActiveCondition(),
        ]);
    }

    public function getActiveProductReviews(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getReviewsCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->activeProductReviews;
            }
        );
    }

    public function getAverageRating(): float
    {
        $ratingSum = 0;
        $ratingCount = 0;
        foreach ($this->getActiveProductReviews() as $productReview) {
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
        return $this->price ? $this->getService()->getPrintPrice($this->price) : '';
    }

    public function getPrintOldPriceAttribute(): string
    {
        return $this->old_price ? $this->getService()->getPrintPrice($this->old_price) : '';
    }

    public function getSaleAttribute(): int
    {
        return $this->getService()->getSale();
    }

    public function getPrintSaleAttribute(): ?string
    {
        return $this->getService()->getPrintSale();
    }

    public function getShowUrlAttribute(): ?string
    {
        return $this->getService()->getShowUrl();
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }

    public function getBanners(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getBannersCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->banners;
            }
        );
    }
}
