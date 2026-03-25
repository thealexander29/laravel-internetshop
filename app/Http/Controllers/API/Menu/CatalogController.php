<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Menu\TreeCatalogResource;
use App\Services\Category\CategoryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends BaseController
{
    public function __invoke(CategoryService $categoryService): AnonymousResourceCollection
    {
        $categories = $categoryService->getCatalogMenus();
        return TreeCatalogResource::collection($categories);
    }
}
