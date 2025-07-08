<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $orders = Order::all();
        return view('order.index', compact('orders'));
    }
}
