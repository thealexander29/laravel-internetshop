<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Menu $menu): View
    {
        return view('menu.show', compact('menu'));
    }
}
