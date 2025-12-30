<?php

namespace App\Http\Controllers\API\Cart;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Cart\IndexRequest;
use App\Http\Resources\Cart\CartResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;

class IndexController extends BaseController
{

    public function __invoke(IndexRequest $request): CartResource
    {
        $data = $request->validated();
        $orderService = new OrderService(orderDataService: new OrderDataService($data));
        return new CartResource($orderService);
    }
}
