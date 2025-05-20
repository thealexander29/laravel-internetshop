<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Product $product): View
    {
        return view('product.edit', compact('product'));
    }
}
