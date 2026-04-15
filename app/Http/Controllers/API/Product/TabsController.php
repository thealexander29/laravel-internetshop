<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Product\TabsRequest;
use App\Http\Resources\Product\TabsResource;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/products/tabs",
    summary: "Получить список табов продуктов",
    tags: ["Product"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/ProductTabsRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(ref: "#/components/schemas/TabsResource")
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
                            new OA\Property(property: "tabs", type: "string", example: "The tabs field is required."),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class TabsController extends BaseController
{
    public function __invoke(TabsRequest $request, ProductService $productService): JsonResponse
    {
        $data = $request->validated();
        $productTabs = $productService->getProductTabs($data);
        return response()->json(new TabsResource($productTabs));
    }
}
