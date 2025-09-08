<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Order\StoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): JsonResponse|OrderResource
    {
        $data = $request->validated();
        $orderService = new OrderService(data: $data);
        if ($orderService->isValidData($data) === false) {
            return response()->json([
                'response_code' => 422,
                'status'        => 'error',
                'message'       => 'Unprocessable Content',
                'errors'        => $orderService->getErrors(),
            ], 422);
        }
        $order = $orderService->storeOrderForAuthUser($data);
        return new OrderResource($order);
    }
}
