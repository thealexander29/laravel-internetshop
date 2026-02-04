<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\Product;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\JsonResponse;

class ShowController extends BaseController
{
    public function __invoke(Product $product): JsonResponse|ProductReviewResource
    {
        $productReviewService = new ProductReviewService(product: $product);
        $productReview = $productReviewService->getUserReview(auth()->user()->id);
        return $productReview
            ? new ProductReviewResource($productReview)
            : $this->sendSuccessResponse(message: 'Вы еще не оставляли отзыв на данный товар');
    }
}
