<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class BaseStatusController extends Controller
{
    protected function sendErrorResponse(Order $order, string $message = ''): JsonResponse
    {
        $orderService = $order->getOrderService();
        return response()->json([
            'response_code' => 422,
            'status'        => 'error',
            'message'       => $message ?: $orderService->getError() ?: 'Не удалось выполнить операцию',
            'errors'        => $orderService->getErrors(),
            'order'         => new OrderResource($order),
        ], 422);
    }

    protected function sendSuccessResponse(Order $order, string $message = ''): JsonResponse
    {
        return response()->json([
            'response_code' => 200,
            'status'        => 'ok',
            'message'       => $message ?: 'OK',
            'errors'        => [],
            'order'         => new OrderResource($order),
        ]);
    }
}
