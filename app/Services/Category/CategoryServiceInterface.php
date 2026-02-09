<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function getProductsCacheKey(string $code): string;

    public function getBannersCacheKey(string $code): string;

    public function getParentCacheKey(string $code): string;

    public function getChildrenCacheKey(string $code): string;

    public function storeCategory(): Category|false;

    public function updateCategory(): Category;

    public function deleteCategory(): bool;

    public function getMainCategories(): Collection;

    public function getSecondLevelCategories(): Collection;

    public function getCategoryByCode(string $code): Category;
}
