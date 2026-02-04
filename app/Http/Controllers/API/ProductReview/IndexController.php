<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends BaseController
{
    public function __invoke(): AnonymousResourceCollection
    {
        $productReviewService = new ProductReviewService();
        $productReviews = $productReviewService->getReviews();
        return ProductReviewResource::collection($productReviews);
    }
}
