<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Order\StoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use Illuminate\Http\JsonResponse;

class StoreController extends BaseController
{
    public function __invoke(StoreRequest $request): JsonResponse|OrderResource
    {
        $data = $request->validated();
        $orderService = new OrderService(orderDataService: new OrderDataService($data));
        $order = $orderService->storeOrderForAuthUser();
        return $order ? new OrderResource($order) : $this->sendOrderErrorResponse($orderService);
    }

    private function sendOrderErrorResponse(OrderService $orderService): JsonResponse
    {
        return $this->sendErrorResponse(
            self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            'Не удалось создать заказ',
            errors: $orderService->getErrors()
        );
    }
}
