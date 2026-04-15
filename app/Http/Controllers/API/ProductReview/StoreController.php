<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\ProductReview\StoreRequest;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/product_reviews",
    summary: "Добавить или обновить отзыв на продукт",
    tags: ["ProductReview"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/ProductReviewStoreRequest")
    ),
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
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNAUTHORIZED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNAUTHORIZED]
        ),
        new OA\Response(
            response: self::HTTP_STATUS_FORBIDDEN,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_FORBIDDEN]
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNPROCESSABLE_ENTITY],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "message", type: "string", example: "Error message"),
                    new OA\Property(
                        property: "errors",
                        properties: [
                            new OA\Property(property: "title", type: "string", example: "The title field is required."),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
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
