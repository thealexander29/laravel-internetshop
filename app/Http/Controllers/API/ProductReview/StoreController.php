<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\ProductReview\StoreRequest;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): JsonResponse|ProductReviewResource
    {
        $data = $request->validated();
        $productReview = ProductReview::create(array_merge($data, [
            'user_id' => auth()->user()->id,
        ]));
        return new ProductReviewResource($productReview);
    }
}
