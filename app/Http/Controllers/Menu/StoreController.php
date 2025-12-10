<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\StoreRequest;
use App\Services\Menu\MenuDataService;
use App\Services\Menu\MenuService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $menuService = new MenuService(menuDataService: new MenuDataService($data));
        $menuService->storeMenu();
        return redirect()->route('menu.index');
    }
}
