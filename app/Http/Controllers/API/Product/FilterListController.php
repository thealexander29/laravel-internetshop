<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Product\FilterRequest;
use App\Http\Resources\Product\FilterListResource;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/products/filters",
    summary: "Получить список значений для фильтрации продуктов",
    tags: ["Product"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/ProductFilterRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(ref: "#/components/schemas/FilterListResource")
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
                            new OA\Property(
                                property: "category_id",
                                type: "string",
                                example: "The selected category id is invalid."
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class FilterListController extends BaseController
{
    public function __invoke(FilterRequest $request, ProductService $productService): JsonResponse
    {
        $data = $request->validated();
        return response()->json(new FilterListResource($productService->getFilterData($data)));
    }
}
