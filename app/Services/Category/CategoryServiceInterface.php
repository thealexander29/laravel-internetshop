<?php

namespace App\Services\Category;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

interface CategoryServiceInterface
{
    public function storeCategory(): Category|false;

    public function updateCategory(): Category;
}
