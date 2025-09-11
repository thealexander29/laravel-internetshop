<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class UpdatePaymentStatusController extends BaseStatusController
{
    public function pay(Order $order): JsonResponse|OrderResource
    {
        if ($order->canUserPay === false) {
            return $this->sendErrorResponse($order);
        }
        $order->getPaymentStatusService()->pay(true);
        return new OrderResource($order);
    }
}
