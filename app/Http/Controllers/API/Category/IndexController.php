<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Models\Category;

class IndexController extends Controller
{
    public function __invoke()
    {
        $categories = Category::query()->whereNull('parent_id')->get();
        return TreeCategoryResource::collection($categories);
    }
}
