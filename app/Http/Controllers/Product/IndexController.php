<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\FilterRequest;
use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Product::getData($request);
        if (Product::isValidData($data) === false) {
            return redirect()->route('product.index');
        }
        $products = Product::getByData($data, true);
        $categories = Category::all();
        $tags = Tag::all();
        $colors = Color::all();
        $groups = Group::all();
        return view('product.index', compact(
            'data',
            'products',
            'categories',
            'tags',
            'colors',
            'groups'
        ));
    }
}
