<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Order $order): RedirectResponse|View
    {
        $this->authorize('update', $order);
        if ($order->getOrderService()->canEdit() === false) {
            return redirect()->route('order.show', compact('order'));
        }
        $shippings = Shipping::all();
        $payments = Payment::all();
        return view('order.edit', compact('order', 'shippings', 'payments'));
    }
}
