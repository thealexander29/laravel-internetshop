<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\Menu\MenuService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Menu $menu): RedirectResponse
    {
        $menuService = new MenuService($menu);
        $menuService->deleteMenu();
        return redirect()->route('menu.index');
    }
}
