<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::all();
        $user = auth()->user();
        return view('product_review.create', compact('products', 'user'));
    }
}
