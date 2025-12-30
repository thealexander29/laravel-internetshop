<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Menu\IndexRequest;
use App\Http\Resources\Menu\TreeMenuResource;
use App\Services\Menu\MenuService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends BaseController
{
    public function __invoke(IndexRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();
        $menuService = new MenuService();
        $menus = $menuService->getMainMenus($data);
        return TreeMenuResource::collection($menus);
    }
}
