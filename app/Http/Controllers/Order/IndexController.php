<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\FilterRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $this->authorize('viewAny', Order::class);
        $data = Order::getData($request);
        if (Order::isValidData($data) === false) {
            return redirect()->route('order.index');
        }
        $orders = Order::getByData($data, true);
        $shippings = Shipping::all();
        $payments = Payment::all();
        return view('order.index', compact('data', 'orders', 'shippings', 'payments'));
    }
}
