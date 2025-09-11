<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class UpdatePaymentStatusController extends Controller
{

    public function pay(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->getPaymentStatusService()->pay();
        return redirect()->route('order.show', compact('order'));
    }

    public function refund(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->getPaymentStatusService()->refund();
        return redirect()->route('order.show', compact('order'));
    }
}
