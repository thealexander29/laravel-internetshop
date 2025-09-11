<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class BaseStatusController extends Controller
{
    protected function sendErrorResponse(Order $order): JsonResponse
    {
        return response()->json([
            'response_code' => 422,
            'status'        => 'error',
            'message'       => 'Unprocessable Content',
            'errors'        => $order->getOrderService()->getErrors(),
        ], 422);
    }
}
