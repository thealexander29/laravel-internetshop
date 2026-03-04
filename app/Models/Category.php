<?php

namespace App\Models;

use App\Http\Filters\CategoryFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Models\Traits\WithTree;
use App\Services\Category\CategoryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    use HasFactory;
    use WithActive;
    use WithFilterData;
    use WithTree;

    const ENTITY_NAME = 'category';
    const AVAILABLE_SORTS = [
        'id',
        'title',
        'code',
        'parent_id',
        'active',
        'sort',
        'created_at',
        'updated_at',
    ];
    protected $table = 'categories';
    protected $guarded = false;
    private ?CategoryService $categoryService = null;
    private ?CategoryService $emptyCategoryService = null;

    public function initService(): void
    {
        $this->categoryService = new CategoryService($this);
    }

    public function getService(): CategoryService
    {
        if ($this->categoryService === null) {
            $this->initService();
        }
        return $this->categoryService;
    }

    public function initEmptyService(): void
    {
        $this->emptyCategoryService = new CategoryService();
    }

    public function getEmptyService(): CategoryService
    {
        if ($this->emptyCategoryService === null) {
            $this->initEmptyService();
        }
        return $this->emptyCategoryService;
    }

    public static function getFilter(array $data): CategoryFilter
    {
        return app()->make(CategoryFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where([
            $this->getEmptyService()->getIsActiveCondition(),
        ]);
    }

    public function getActiveProducts(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getProductsCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->activeProducts;
            }
        );
    }

    public function getAllActiveProducts(): Collection
    {
        $products = $this->getActiveProducts();
        foreach ($this->getActiveChildren() as $child) {
            $products = $products->merge($child->getAllActiveProducts());
        }
        return $products;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getService()->getImageUrl($this->preview_image);
    }

    public function getBackgroundImageUrlAttribute(): string
    {
        $categoryService = $this->getService();
        if ($this->background_image) {
            return $categoryService->getBackgroundImageUrl($this->background_image);
        }
        $parent = $this->getParent();
        if ($parent) {
            return $parent->backgroundImageUrl;
        }
        return $categoryService->getBackgroundImageUrl();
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
