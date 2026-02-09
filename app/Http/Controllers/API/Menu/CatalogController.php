<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\API\BaseController;
use App\Services\Menu\MenuService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends BaseController
{
    public function __invoke(): AnonymousResourceCollection
    {
        $menuService = new MenuService();
        return $menuService->getCatalogMenus();
    }
}
