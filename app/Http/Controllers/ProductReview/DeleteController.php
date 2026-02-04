<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(ProductReview $productReview): RedirectResponse
    {
        $productReviewService = new ProductReviewService($productReview);
        $productReviewService->deleteProductReview();
        return redirect()->route('product_review.index');
    }
}
