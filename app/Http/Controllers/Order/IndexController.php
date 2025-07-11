<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $this->authorize('viewAny', Order::class);
        $orders = Order::all();
        return view('order.index', compact('orders'));
    }
}
