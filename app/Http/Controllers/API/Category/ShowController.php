<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Services\Category\CategoryService;

class ShowController extends BaseController
{
    public function __invoke(string $code): TreeCategoryResource
    {
        $categoryService = new CategoryService();
        $category = $categoryService->getCategoryByCode($code);
        return new TreeCategoryResource($category);
    }
}
