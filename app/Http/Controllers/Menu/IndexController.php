<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $menus = Menu::all();
        return view('menu.index', compact('menus'));
    }
}
