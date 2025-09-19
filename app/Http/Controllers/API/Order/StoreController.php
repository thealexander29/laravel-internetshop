<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Order\StoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use Illuminate\Http\JsonResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): JsonResponse|OrderResource
    {
        $data = $request->validated();
        $orderService = new OrderService(orderDataService: new OrderDataService($data));
        $order = $orderService->storeOrderForAuthUser();
        return $order ? new OrderResource($order) : $this->sendErrorResponse($orderService);
    }

    private function sendErrorResponse(OrderService $orderService): JsonResponse
    {
        return response()->json([
            'response_code' => 422,
            'status'        => 'error',
            'message'       => 'Unprocessable Content',
            'errors'        => $orderService->getErrors(),
        ], 422);
    }
}
