<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(ProductReview $productReview): View
    {
        return view('product_review.show', compact('productReview'));
    }
}
