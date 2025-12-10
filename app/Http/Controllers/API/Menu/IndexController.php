<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Menu\IndexRequest;
use App\Http\Resources\Menu\MenuResource;
use App\Services\Menu\MenuService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    public function __invoke(IndexRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();
        $menuService = new MenuService();
        $menus = $menuService->getMenus($data);
        return MenuResource::collection($menus);
    }
}
