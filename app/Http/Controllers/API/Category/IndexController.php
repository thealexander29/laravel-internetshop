<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        $categoryService = new CategoryService();
        $categories = $categoryService->getMainCategories();
        return TreeCategoryResource::collection($categories);
    }
}
