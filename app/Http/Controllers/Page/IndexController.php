<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\FilterRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Page::getData($request);
        if (Page::isValidData($data) === false) {
            return redirect()->route('page.index');
        }
        $pages = Page::getByData($data, true);
        $parents = Page::all();
        return view('page.index', compact('data', 'pages', 'parents'));
    }
}
