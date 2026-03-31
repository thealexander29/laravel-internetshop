<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\ProductReview\StoreRequest;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\JsonResponse;

class StoreController extends BaseController
{
    public function __invoke(
        StoreRequest $request,
        ProductReviewService $productReviewService
    ): JsonResponse|ProductReviewResource {
        $data = $request->validated();
        $productReviewService = new ProductReviewService();
        $productReview = $productReviewService->storeOrUpdateUserReview($data);
        return $productReview
            ? new ProductReviewResource($productReview)
            : $this->sendErrorResponse(self::HTTP_STATUS_UNPROCESSABLE_ENTITY);
    }
}
