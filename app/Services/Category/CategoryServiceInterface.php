<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function getShowCacheKey(string $code): string;

    public function storeCategory(): Category|false;

    public function updateCategory(): Category;

    public function deleteCategory(): bool;

    public function getMainCategories(): Collection;

    public function getSecondLevelCategories(): Collection;

    public function getCategoryByCode(string $code): Category;
}
