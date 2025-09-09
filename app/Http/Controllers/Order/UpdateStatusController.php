<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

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
        $order->complete();
        return redirect()->route('order.show', compact('order'));
    }

    public function reset(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->reset();
        return redirect()->route('order.show', compact('order'));
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);
        $order->cancel();
        return redirect()->route('order.show', compact('order'));
    }
}
