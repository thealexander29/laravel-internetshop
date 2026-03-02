<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\FilterRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Category::getData($request);
        if (Category::isValidData($data) === false) {
            return redirect()->route('category.index');
        }
        $categories = Category::getByData($data, true);
        $parents = Category::all();
        return view('category.index', compact('data', 'categories', 'parents'));
    }
}
