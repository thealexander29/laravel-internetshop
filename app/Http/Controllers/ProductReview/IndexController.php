<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $productReviews = ProductReview::all();
        return view('product_review.index', compact('productReviews'));
    }
}
