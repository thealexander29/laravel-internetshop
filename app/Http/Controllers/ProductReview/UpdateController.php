<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductReview\UpdateRequest;
use App\Models\ProductReview;
use App\Services\Product\ProductReviewService;
use App\Services\Product\ProductService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, ProductReview $productReview): RedirectResponse
    {
        $data = $request->validated();
        $productReviewService = new ProductReviewService($productReview);
        $productReviewService->updateProductReview($data);
        return redirect()->route('product_review.show', compact('productReview'));
    }
}
