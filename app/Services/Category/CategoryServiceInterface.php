<?php

namespace App\Services\Category;

use App\Models\Category;

interface CategoryServiceInterface
{
    public function storeCategory(): Category|false;

    public function updateCategory(): Category;

    public function deleteCategory(): bool;
}
