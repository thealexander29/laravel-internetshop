<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Product\IndexRequest;
use App\Http\Resources\Product\IndexProductResource;
use App\Services\Product\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/products",
    summary: "Получить список продуктов",
    tags: ["Product"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/ProductIndexRequest")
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
                        items: new OA\Items(ref: "#/components/schemas/IndexProductResource")
                    ),
                    new OA\Property(
                        property: "meta",
                        properties: [
                            new OA\Property(property: "current_page", type: "integer", example: 2),
                            new OA\Property(property: "last_page", type: "integer", example: 4),
                            new OA\Property(property: "per_page", type: "integer", example: 10),
                            new OA\Property(property: "total", type: "integer", example: 40),
                        ],
                        type: "object"
                    ),
                    new OA\Property(
                        property: "links",
                        properties: [
                            new OA\Property(
                                property: "first",
                                type: "string",
                                example: "http://laravel-internetshop/api/products?page=1"
                            ),
                            new OA\Property(
                                property: "last",
                                type: "string",
                                example: "http://laravel-internetshop/api/products?page=4"
                            ),
                            new OA\Property(
                                property: "prev",
                                type: "string",
                                nullable: true,
                                example: "http://laravel-internetshop/api/products?page=1"
                            ),
                            new OA\Property(
                                property:
                                "next",
                                type: "string",
                                example: "http://laravel-internetshop/api/products?page=3"
                            ),
                        ],
                        type: "object"
                    ),
                ]
            )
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
                                property: "keyword",
                                type: "string",
                                example: "The keyword field must be a string."
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class IndexController extends BaseController
{
    public function __invoke(IndexRequest $request, ProductService $productService): AnonymousResourceCollection
    {
        $data = $request->validated();
        $products = $productService->getProducts($data);
        return IndexProductResource::collection($products);
    }
}
