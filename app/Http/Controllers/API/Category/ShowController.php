<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;

class ShowController extends Controller
{
    public function __invoke(string $code): TreeCategoryResource
    {
        $category = Category::query()->where([
            ['code', $code],
            CategoryService::getIsActiveCondition(),
        ])->firstOrFail();
        return new TreeCategoryResource($category);
    }
}
