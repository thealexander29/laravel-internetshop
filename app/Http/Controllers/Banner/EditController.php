<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Product;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Banner $banner): View
    {
        $products = Product::all();
        $categories = Category::all();
        return view('banner.edit', compact('banner', 'products', 'categories'));
    }
}
