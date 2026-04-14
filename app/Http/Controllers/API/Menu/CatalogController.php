<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Menu\TreeCatalogResource;
use App\Services\Category\CategoryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/menus/catalog",
    summary: "Получить дерево меню категорий",
    tags: ["Menu"],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "data",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/TreeCatalogResource")
                    )
                ]
            )
        )
    ]
)]
class CatalogController extends BaseController
{
    public function __invoke(CategoryService $categoryService): AnonymousResourceCollection
    {
        $categories = $categoryService->getCatalogMenus();
        return TreeCatalogResource::collection($categories);
    }
}
