<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(ProductReview $productReview): RedirectResponse
    {
        $productReview->delete();
        return redirect()->route('product_review.index');
    }
}
