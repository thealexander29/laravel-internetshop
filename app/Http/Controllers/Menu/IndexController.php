<?php

namespace App\Http\Controllers\Menu;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Menu;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Menu::getData($request);
        $menus = Menu::getByData($data);
        return view('menu.index', compact('data', 'menus'));
    }
}
