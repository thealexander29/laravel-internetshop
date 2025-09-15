<?php

namespace App\Http\Controllers\API\Order;

use App\Models\Order;
use Illuminate\Http\JsonResponse;

class UpdateStatusController extends BaseStatusController
{
    public function click(Order $order): JsonResponse
    {
        if ($order->canUserClick === false) {
            $this->sendErrorResponse($order);
        }
        $order->getOrderStatusService()->click(true);
        return $this->sendSuccessResponse($order, 'Заказ скоро будет доставлен');
    }

    public function cancel(Order $order): JsonResponse
    {
        if ($order->canUserCancel === false) {
            $this->sendErrorResponse($order);
        }
        $order->getOrderStatusService()->cancel(true);
        return $this->sendSuccessResponse($order, 'Заказ отменен');
    }
}
