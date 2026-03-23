<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function storeCategory(): Category|false;

    public function updateCategory(): bool;

    public function deleteCategory(): bool;

    public function getMainCategories(): Collection;

    public function getSecondLevelCategories(): Collection;

    public function getCategoryById(int $id): ?Category;

    public function getCategoryByCode(string $code): Category;

    public function getActiveProducts(Category $category): Collection;

    public function getBanners(Category $category): Collection;

    public function getParent(Category $category): ?Category;

    public function getActiveChildren(Category $category): Collection;
}
