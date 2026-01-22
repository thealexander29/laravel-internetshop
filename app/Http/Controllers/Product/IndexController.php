<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Product;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Product::getData($request);
        $products = Product::getByData($data);
        return view('product.index', compact('data', 'products'));
    }
}
