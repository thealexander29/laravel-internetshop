<?php

namespace App\Http\Controllers\API\Cart;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Cart\IndexRequest;
use App\Http\Resources\Cart\CartResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/cart",
    summary: "Получить актуальную информацию по корзине",
    tags: ["Cart"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/CartIndexRequest")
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
                        items: new OA\Items(ref: "#/components/schemas/CartResource")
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
                            new OA\Property(property: "cart", type: "string", example: "The cart field is required."),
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
    public function __invoke(IndexRequest $request): CartResource
    {
        $data = $request->validated();
        $orderService = new OrderService(orderDataService: new OrderDataService($data));
        return new CartResource($orderService);
    }
}
