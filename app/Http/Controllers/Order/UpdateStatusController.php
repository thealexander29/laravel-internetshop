<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Order\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Config;

class UpdateStatusController extends Controller
{
    public function next(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->setNextStatus();
        return redirect()->route('order.show', compact('order'));
    }

    public function complete(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->setCompletedStatus();
        return redirect()->route('order.show', compact('order'));
    }

    public function reset(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->setDefaultStatus();
        return redirect()->route('order.show', compact('order'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->setCancelStatus();
        return redirect()->route('order.show', compact('order'));
    }
}
