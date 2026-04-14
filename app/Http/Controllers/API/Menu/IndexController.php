<?php

namespace App\Http\Controllers\API\Menu;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Menu\IndexRequest;
use App\Http\Resources\Menu\TreeMenuResource;
use App\Services\Menu\MenuService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/menus",
    summary: "Получить дерево пунктов меню",
    tags: ["Menu"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/MenuIndexRequest")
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
                        items: new OA\Items(ref: "#/components/schemas/TreeMenuResource")
                    )
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNPROCESSABLE_ENTITY]
        )
    ]
)]
class IndexController extends BaseController
{
    public function __invoke(IndexRequest $request, MenuService $menuService): AnonymousResourceCollection
    {
        $data = $request->validated();
        $menus = $menuService->getMainMenus($data);
        return TreeMenuResource::collection($menus);
    }
}
