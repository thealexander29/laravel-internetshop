<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class UpdateStatusController extends BaseStatusController
{
    public function click(Order $order): JsonResponse|OrderResource
    {
        if ($order->canUserClick === false) {
            $this->sendErrorResponse($order);
        }
        $order->getOrderStatusService()->click(true);
        return new OrderResource($order);
    }

    public function cancel(Order $order): JsonResponse|OrderResource
    {
        if ($order->canUserCancel === false) {
            $this->sendErrorResponse($order);
        }
        $order->getOrderStatusService()->cancel(true);
        return new OrderResource($order);
    }
}
