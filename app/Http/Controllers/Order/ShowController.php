<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Order $order): View
    {
        $this->authorize('view', $order);
        return view('order.show', compact('order'));
    }
}
