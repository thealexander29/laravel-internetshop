<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Order $order): View
    {
        return view('order.show', compact('order'));
    }
}
