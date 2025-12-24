<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Http\Resources\Order\OrderResource;
use App\Services\Order\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    public function __invoke(): JsonResponse|AnonymousResourceCollection
    {

        $orderService = new OrderService();
        $orders = $orderService->getUserOrders();
        return OrderResource::collection($orders);
    }
}
