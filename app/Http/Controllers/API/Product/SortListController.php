<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/products/sorts",
    summary: "Получить список значений для сортировки продуктов",
    tags: ["Product"],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "sort-asc", type: "string", example: "По популярности"),
                    new OA\Property(property: "title-asc", type: "string", example: "По алфавиту"),
                    new OA\Property(property: "price-asc", type: "string", example: "По возрастанию цены"),
                    new OA\Property(property: "price-desc", type: "string", example: "По убыванию цены"),
                    new OA\Property(property: "id-desc", type: "string", example: "По новизне"),
                    new OA\Property(property: "count-desc", type: "string", example: "По количеству на складе"),
                ]
            )
        )
    ]
)]
class SortListController extends BaseController
{
    public function __invoke(ProductService $productService): JsonResponse
    {
        return response()->json($productService->getSortData());
    }
}
