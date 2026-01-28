<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\FilterRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $this->authorize('viewAny', Order::class);
        $data = Order::getData($request);
        $orders = Order::getByData($data, true);
        $shippings = Shipping::all();
        $payments = Payment::all();
        return view('order.index', compact('data', 'orders', 'shippings', 'payments'));
    }
}
