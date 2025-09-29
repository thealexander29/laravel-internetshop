<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;

class ShowController extends Controller
{
    public function __invoke(Product $product): JsonResponse|ProductReviewResource
    {
        $productReview = ProductReview::query()->where([
            'product_id' => $product->id,
            'user_id'    => auth()->user()->id,
        ])->first();
        return $productReview ? new ProductReviewResource($productReview) : response()->json([
            'response_code' => 404,
            'status'        => 'success',
            'message'       => 'Product review is not found',
        ], 404);
    }
}
