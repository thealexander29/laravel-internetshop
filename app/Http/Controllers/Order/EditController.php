<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Order $order): View
    {
        $this->authorize('update', $order);
        return view('order.edit', compact('order'));
    }
}
