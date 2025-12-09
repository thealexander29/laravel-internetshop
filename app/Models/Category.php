<?php

namespace App\Models;

use App\Models\Traits\WithActive;
use App\Services\Category\CategoryService;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use WithActive;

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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function children(): HasMany
    {
        list($sort, $order) = $this->getCategoryService()->getDefaultSort();
        return $this->hasMany(Category::class, 'parent_id')->orderBy($sort, $order)->where([
            CategoryService::getIsActiveCondition(),
        ]);
    }

    public function getAllIdsAttribute(): array
    {
        $categoryIds = [$this->id];
        foreach ($this->children as $child) {
            $categoryIds = array_merge($categoryIds, $child->allIds);
        }
        return $categoryIds;
    }

    public function getAllChildrenAttribute(): Collection
    {
        $children = $this->children;
        foreach ($this->children as $child) {
            $children = $children->merge($child->allChildren);
        }
        return $children;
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
}
