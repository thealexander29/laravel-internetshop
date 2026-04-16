<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Order\StoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/orders",
    summary: "Оформить заказ",
    tags: ["Order"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/OrderStoreRequest")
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
                        items: new OA\Items(ref: "#/components/schemas/OrderResource")
                    )
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNAUTHORIZED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNAUTHORIZED]
        ),
        new OA\Response(
            response: self::HTTP_STATUS_FORBIDDEN,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_FORBIDDEN]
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
class StoreController extends BaseController
{
    public function __invoke(StoreRequest $request): JsonResponse|OrderResource
    {
        $data = $request->validated();
        $orderService = new OrderService(orderDataService: new OrderDataService($data));
        $order = $orderService->storeOrderForAuthUser();
        return $order ? new OrderResource($order) : $this->sendOrderErrorResponse($orderService);
    }

    private function sendOrderErrorResponse(OrderService $orderService): JsonResponse
    {
        return $this->sendErrorResponse(
            self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            'Не удалось создать заказ',
            errors: $orderService->getErrors()
        );
    }
}
