<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Models\Category;

class ShowController extends Controller
{
    public function __invoke(string $code): TreeCategoryResource
    {
        $category = Category::query()->where('code', $code)->firstOrFail();
        return new TreeCategoryResource($category);
    }
}
