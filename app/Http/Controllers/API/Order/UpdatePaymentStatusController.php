<?php

namespace App\Http\Controllers\API\Order;

use App\Models\Order;
use Illuminate\Http\JsonResponse;

class UpdatePaymentStatusController extends BaseStatusController
{
    public function pay(Order $order): JsonResponse
    {
        if ($order->getPaymentStatusService()->pay(true)) {
            return $this->sendSuccessResponse(message: 'Заказ оплачен');
        }
        return $this->sendOrderStatusErrorResponse($order);
    }
}
