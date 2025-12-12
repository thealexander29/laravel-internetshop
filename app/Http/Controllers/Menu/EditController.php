<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Menu $menu): View
    {
        $menus = Menu::all();
        return view('menu.edit', compact('menu', 'menus'));
    }
}
