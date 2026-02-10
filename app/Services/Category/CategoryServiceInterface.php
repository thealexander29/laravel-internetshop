<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function getProductsCacheKey(int $id): string;

    public function getBannersCacheKey(int $id): string;

    public function getParentCacheKey(int $id): string;

    public function getChildrenCacheKey(int $id): string;

    public function storeCategory(): Category|false;

    public function updateCategory(): Category;

    public function deleteCategory(): bool;

    public function getMainCategories(): Collection;

    public function getSecondLevelCategories(): Collection;

    public function getCategoryById(int $id): ?Category;

    public function getCategoryByCode(string $code): Category;
}
