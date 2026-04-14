<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Services\Category\CategoryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/categories",
    summary: "Получить дерево категорий",
    tags: ["Category"],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "data",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/TreeCategoryResource")
                    )
                ]
            )
        )
    ]
)]
class IndexController extends BaseController
{
    public function __invoke(CategoryService $categoryService): AnonymousResourceCollection
    {
        $categories = $categoryService->getMainCategories();
        return TreeCategoryResource::collection($categories);
    }
}
