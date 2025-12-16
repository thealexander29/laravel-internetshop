<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\Controller;
use App\Http\Resources\Menu\TreeMenuResource;
use App\Services\Menu\MenuService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        $menuService = new MenuService();
        $menus = $menuService->getCatalogMenus();
        return TreeMenuResource::collection($menus);
    }
}
