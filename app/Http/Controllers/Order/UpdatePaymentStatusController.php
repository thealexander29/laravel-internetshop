<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Order\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Config;

class UpdatePaymentStatusController extends Controller
{

    public function pay(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->pay();
        return redirect()->route('order.show', compact('order'));
    }

    public function refund(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->refund();
        return redirect()->route('order.show', compact('order'));
    }
}
