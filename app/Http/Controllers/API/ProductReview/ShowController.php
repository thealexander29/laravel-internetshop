<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;

class ShowController extends BaseController
{
    public function __invoke(Product $product): JsonResponse|ProductReviewResource
    {
        $productReview = ProductReview::query()->where([
            'product_id' => $product->id,
            'user_id'    => auth()->user()->id,
        ])->first();
        return $productReview
            ? new ProductReviewResource($productReview)
            : $this->sendSuccessResponse('Вы еще не оставляли отзыв на данный товар');
    }
}
