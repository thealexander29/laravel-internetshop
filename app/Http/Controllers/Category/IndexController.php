<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\FilterRequest;
use App\Models\Category;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Category::getData($request);
        $categories = Category::getByData($data, true);
        $parents = Category::all();
        return view('category.index', compact('data', 'categories', 'parents'));
    }
}
