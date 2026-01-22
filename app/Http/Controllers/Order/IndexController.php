<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Order;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $this->authorize('viewAny', Order::class);
        $data = Order::getData($request);
        $orders = Order::getByData($data);
        return view('order.index', compact('data', 'orders'));
    }
}
