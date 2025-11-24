<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;

class IndexController extends Controller
{
    public function __invoke()
    {
        $categories = Category::query()->whereNull('parent_id')->where([
                CategoryService::getIsActiveCondition(),
            ])->get();
        return TreeCategoryResource::collection($categories);
    }
}
