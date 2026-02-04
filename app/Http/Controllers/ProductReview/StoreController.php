<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductReview\StoreRequest;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $productService = new ProductReviewService();
        $productService->storeProductReview($data);
        return redirect()->route('product_review.index');
    }
}
