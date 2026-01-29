<?php

namespace App\Models;

use App\Http\Filters\CategoryFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Models\Traits\WithTree;
use App\Services\Category\CategoryService;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use WithActive;
    use WithFilterData;
    use WithTree;

    protected $table = 'categories';
    protected $guarded = false;
    private ?CategoryService $categoryService = null;

    public function initCategoryService(): void
    {
        $this->categoryService = new CategoryService($this);
    }

    public function getCategoryService(): CategoryService
    {
        if ($this->categoryService === null) {
            $this->initCategoryService();
        }
        return $this->categoryService;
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
            ProductService::getIsActiveCondition(),
        ]);
    }

    public function getAllActiveProductsAttribute(): Collection
    {
        $products = $this->activeProducts;
        foreach ($this->activeChildren as $child) {
            $products = $products->merge($child->allActiveProducts);
        }
        return $products;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getCategoryService()->getImageUrl($this->preview_image);
    }

    public function getBackgroundImageUrlAttribute(): string
    {
        $categoryService = $this->getCategoryService();
        if ($this->background_image) {
            return $categoryService->getBackgroundImageUrl($this->background_image);
        }
        if ($this->parent) {
            return $this->parent->backgroundImageUrl;
        }
        return $categoryService->getBackgroundImageUrl();
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }
}
