<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\UpdateRequest;
use App\Models\Order;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $data = $request->validated();
        $orderService = new OrderService($order, new OrderDataService($data));
        return $orderService->updateOrder()
            ? redirect()->route('order.show', compact('order'))
            : back()->withErrors($orderService->getErrors());
    }
}
