<?php

namespace App\Http\Controllers\API\Order;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Patch(
    path: "/api/orders/{order}/click",
    summary: "Доставить заказ по клику",
    tags: ["Order"],
    parameters: [
        new OA\Parameter(
            name: "id",
            description: "ID заказа",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "integer")
        )
    ],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(
                        property: "message",
                        description: "Информация об успешно выполненной операции",
                        type: "string",
                        example: "Заказ скоро будет доставлен"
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
                    new OA\Property(
                        property: "response_code",
                        type: "integer",
                        example: self::HTTP_STATUS_UNPROCESSABLE_ENTITY
                    ),
                    new OA\Property(property: "status", type: "string", example: "error"),
                    new OA\Property(
                        property: "message",
                        description: "Информация о неуспешно выполненной операции",
                        type: "string",
                        example: "Неверный пользователь, статус заказа или оплаты"
                    ),
                    new OA\Property(
                        property: "errors",
                        properties: [
                            new OA\Property(
                                property: "order_status",
                                type: "string",
                                example: "Неверный пользователь, статус заказа или оплаты"
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
#[OA\Patch(
    path: "/api/orders/{order}/cancel",
    summary: "Отменить заказ",
    tags: ["Order"],
    parameters: [
        new OA\Parameter(
            name: "id",
            description: "ID заказа",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "integer")
        )
    ],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(
                        property: "message",
                        description: "Информация об успешно выполненной операции",
                        type: "string",
                        example: "Заказ отменен"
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
                    new OA\Property(
                        property: "response_code",
                        type: "integer",
                        example: self::HTTP_STATUS_UNPROCESSABLE_ENTITY
                    ),
                    new OA\Property(property: "status", type: "string", example: "error"),
                    new OA\Property(
                        property: "message",
                        description: "Информация о неуспешно выполненной операции",
                        type: "string",
                        example: "Неверный пользователь, статус заказа или оплаты"
                    ),
                    new OA\Property(
                        property: "errors",
                        properties: [
                            new OA\Property(
                                property: "order_status",
                                type: "string",
                                example: "Неверный пользователь, статус заказа или оплаты"
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class UpdateStatusController extends BaseStatusController
{
    public function click(Order $order): JsonResponse
    {
        if ($order->getOrderStatusService()->click()) {
            return $this->sendSuccessResponse(message: 'Заказ скоро будет доставлен');
        }
        return $this->sendOrderStatusErrorResponse($order);
    }

    public function cancel(Order $order): JsonResponse
    {
        if ($order->getOrderStatusService()->cancel(true)) {
            return $this->sendSuccessResponse(message: 'Заказ отменен');
        }
        return $this->sendOrderStatusErrorResponse($order);
    }
}
