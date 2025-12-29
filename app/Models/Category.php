<?php

namespace App\Models;

use App\Models\Traits\WithActive;
use App\Models\Traits\WithTree;
use App\Services\Category\CategoryService;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use WithActive;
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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->where([
            ProductService::getIsActiveCondition(),
        ]);
    }

    public function getAllProductsAttribute(): Collection
    {
        $products = $this->products;
        foreach ($this->children as $child) {
            $products = $products->merge($child->allProducts);
        }
        return $products;
    }

    public function getImageUrlAttribute(): string
    {
        $image = $this->preview_image ?: $this->getCategoryService()->getDefaultImage();
        return url("storage/{$image}");
    }

    public function getBackgroundImageUrlAttribute(): string
    {
        if ($this->background_image) {
            return $this->getImageUrl($this->background_image);
        }
        if ($this->parent) {
            return $this->parent->backgroundImageUrl;
        }
        return $this->getImageUrl($this->getCategoryService()->getDefaultBackgroundImage());
    }

    private function getImageUrl(string $image): string
    {
        return url("storage/{$image}");
    }
}
