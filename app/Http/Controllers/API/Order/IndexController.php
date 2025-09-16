<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    public function __invoke(): JsonResponse|AnonymousResourceCollection
    {
        $orders = Order::where('user_id', auth()->user()->id)->get();
        return OrderResource::collection($orders);
    }
}
