<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Banner\FilterRequest;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Banner::getData($request);
        if (Banner::isValidData($data) === false) {
            return redirect()->route('banner.index');
        }
        $banners = Banner::getByData($data, true);
        $products = Product::all();
        $categories = Category::all();
        return view('banner.index', compact('data', 'banners', 'products', 'categories'));
    }
}
