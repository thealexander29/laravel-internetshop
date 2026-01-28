<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\FilterRequest;
use App\Models\Menu;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Menu::getData($request);
        $menus = Menu::getByData($data, true);
        $parents = Menu::all();
        return view('menu.index', compact('data', 'menus', 'parents'));
    }
}
