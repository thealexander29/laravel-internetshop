<?php

namespace App\Http\Controllers\API\Page;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Page\PageResource;
use App\Services\Page\PageService;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/pages/{code}",
    summary: "Получить информацию по странице сайта",
    tags: ["Page"],
    parameters: [
        new OA\Parameter(
            name: "code",
            description: "Код страницы",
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
                        items: new OA\Items(ref: "#/components/schemas/PageResource")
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
    public function __invoke(string $code, PageService $pageService): PageResource
    {
        $page = $pageService->getPageByCode($code);
        return new PageResource($page);
    }
}
