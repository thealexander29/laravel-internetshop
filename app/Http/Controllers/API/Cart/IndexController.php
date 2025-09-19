<?php

namespace App\Http\Controllers\API\Cart;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Cart\IndexRequest;
use App\Http\Resources\Cart\CartResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;

class IndexController extends Controller
{

    public function __invoke(IndexRequest $request): CartResource
    {
        $data = $request->validated();
        $orderService = new OrderService(orderDataService: new OrderDataService($data));
        return new CartResource($orderService->getCartService());
    }
}
