<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Product\ShowProductResource;
use App\Services\Product\ProductService;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/products/{sku}",
    summary: "Получить карточку продукта",
    tags: ["Product"],
    parameters: [
        new OA\Parameter(
            name: "sku",
            description: "SKU продукта",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "string")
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
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/ShowProductResource")
                    )
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_NOT_FOUND,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_NOT_FOUND]
        )
    ]
)]
class ShowController extends BaseController
{
    public function __invoke(string $sku, ProductService $productService): ShowProductResource
    {
        $product = $productService->getProductBySku($sku);
        return new ShowProductResource($product);
    }
}
