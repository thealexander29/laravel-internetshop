<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/product_reviews",
    summary: "Получить список отзывов",
    tags: ["ProductReview"],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "data",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/ProductReviewResource")
                    )
                ]
            )
        )
    ]
)]
class IndexController extends BaseController
{
    public function __invoke(ProductReviewService $productReviewService): AnonymousResourceCollection
    {
        $productReviews = $productReviewService->getReviews();
        return ProductReviewResource::collection($productReviews);
    }
}
