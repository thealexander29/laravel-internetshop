<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $shippings = Shipping::all();
        return view('shipping.index', compact('shippings'));
    }
}
