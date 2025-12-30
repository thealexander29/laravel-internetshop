<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class BaseStatusController extends BaseController
{
    protected function sendOrderStatusErrorResponse(Order $order, string $message = ''): JsonResponse
    {
        $orderService = $order->getOrderService();
        return $this->sendErrorResponse(
            self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            $message ?: $orderService->getError() ?: 'Не удалось выполнить операцию',
            errors: $orderService->getErrors(),
            data: [
                'order' => new OrderResource($order),
            ]
        );
    }
}
