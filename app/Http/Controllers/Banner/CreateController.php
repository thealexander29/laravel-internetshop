<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::all();
        $categories = Category::all();
        return view('banner.create', compact('products', 'categories'));
    }
}
