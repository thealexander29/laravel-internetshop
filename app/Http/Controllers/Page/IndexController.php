<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\FilterRequest;
use App\Models\Page;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Page::getData($request);
        $pages = Page::getByData($data, true);
        $parents = Page::all();
        return view('page.index', compact('data', 'pages', 'parents'));
    }
}
