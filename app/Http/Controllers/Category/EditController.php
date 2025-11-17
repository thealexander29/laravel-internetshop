<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Category $category): View
    {
        $categories = Category::all();
        return view('category.edit', compact('category', 'categories'));
    }
}
