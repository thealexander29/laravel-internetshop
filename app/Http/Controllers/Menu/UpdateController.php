<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\UpdateRequest;
use App\Models\Menu;
use App\Services\Menu\MenuDataService;
use App\Services\Menu\MenuService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();
        $menuService = new MenuService($menu, new MenuDataService($data));
        $menu = $menuService->updateMenu();
        return redirect()->route('menu.show', compact('menu'));
    }
}
