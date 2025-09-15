<?php

namespace App\Http\Controllers\API\Order;

use App\Models\Order;
use Illuminate\Http\JsonResponse;

class UpdatePaymentStatusController extends BaseStatusController
{
    public function pay(Order $order): JsonResponse
    {
        if ($order->canUserPay === false) {
            return $this->sendErrorResponse($order);
        }
        $order->getPaymentStatusService()->pay(true);
        return $this->sendSuccessResponse($order, 'Заказ оплачен');
    }
}
