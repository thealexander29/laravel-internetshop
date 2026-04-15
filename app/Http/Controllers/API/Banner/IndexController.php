<?php

namespace App\Http\Controllers\API\Banner;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Banner\IndexRequest;
use App\Http\Resources\Banner\BannerResource;
use App\Services\Banner\BannerService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/banners",
    summary: "Получить список баннеров",
    tags: ["Banner"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/BannerIndexRequest")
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
                        items: new OA\Items(ref: "#/components/schemas/BannerResource")
                    )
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
                            new OA\Property(property: "types", type: "string", example: "The types field is required."),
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
    public function __invoke(IndexRequest $request, BannerService $bannerService): AnonymousResourceCollection
    {
        $data = $request->validated();
        $banners = $bannerService->getBanners($data);
        return BannerResource::collection($banners);
    }
}
