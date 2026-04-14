<?php

namespace App\Http\Controllers\API\Category;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Category\TreeCategoryResource;
use App\Services\Category\CategoryService;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/categories/{code}",
    summary: "Получить дерево категории",
    tags: ["Category"],
    parameters: [
        new OA\Parameter(
            name: "code",
            description: "Код категории",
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
                        items: new OA\Items(ref: "#/components/schemas/TreeCategoryResource")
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
    public function __invoke(string $code, CategoryService $categoryService): TreeCategoryResource
    {
        $category = $categoryService->getCategoryByCode($code);
        return new TreeCategoryResource($category);
    }
}
