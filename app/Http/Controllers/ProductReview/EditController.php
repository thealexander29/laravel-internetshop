<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(ProductReview $productReview): View
    {
        return view('product_review.edit', compact('productReview'));
    }
}
