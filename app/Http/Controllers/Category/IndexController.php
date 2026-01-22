<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Category;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Category::getData($request);
        $categories = Category::getByData($data);
        return view('category.index', compact('data', 'categories'));
    }
}
