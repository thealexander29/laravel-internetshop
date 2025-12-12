<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $menus = Menu::all();
        return view('menu.create', compact('menus'));
    }
}
