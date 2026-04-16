<?php

namespace App\Http\Controllers\API\Wishlist;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Wishlist\IndexRequest;
use App\Http\Resources\Wishlist\WishlistResource;
use App\Services\Wishlist\WishlistService;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/wishlist",
    summary: "Получить актуальную информацию по списку избранного",
    tags: ["Wishlist"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/WishlistIndexRequest")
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
                        items: new OA\Items(ref: "#/components/schemas/WishlistResource")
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
                            new OA\Property(
                                property: "wishlist",
                                type: "string",
                                example: "The wishlist field is required."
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

    public function __invoke(IndexRequest $request): WishlistResource
    {
        $data = $request->validated();
        $wishlistService = new WishlistService($data['wishlist']);
        return new WishlistResource($wishlistService);
    }
}
