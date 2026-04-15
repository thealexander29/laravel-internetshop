<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\Product;
use App\Services\Product\ProductReviewService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/products/{id}/review",
    summary: "Получить отзыв на продукт",
    tags: ["ProductReview"],
    parameters: [
        new OA\Parameter(
            name: "id",
            description: "ID продукта",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "integer")
        )
    ],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "data",
                        description: "Отзыв на продукт, если он был оставлен пользователем",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/ProductReviewResource")
                    ),
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(
                        property: "message",
                        description: "Информация об отсутствующем отзыве на продукт",
                        type: "string",
                        example: "Вы еще не оставляли отзыв на данный товар"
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
            response: self::HTTP_STATUS_NOT_FOUND,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_NOT_FOUND]
        )
    ]
)]
class ShowController extends BaseController
{
    public function __invoke(Product $product, ProductReviewService $productReviewService): JsonResponse|ProductReviewResource
    {
        $productReview = $productReviewService->getProductReviewByProductAndUser($product, auth()->user());
        return $productReview
            ? new ProductReviewResource($productReview)
            : $this->sendSuccessResponse(
                message: 'Вы еще не оставляли отзыв на данный товар',
                data: ['data' => []]
            );
    }
}
