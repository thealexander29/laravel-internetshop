<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Tag;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::all();
        $tags = Tag::all();
        $colors = Color::all();
        return view('product.create', compact('categories', 'tags', 'colors'));
    }
}
