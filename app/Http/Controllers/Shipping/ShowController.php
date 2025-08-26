<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Shipping $shipping): View
    {
        return view('shipping.show', compact('shipping'));
    }
}
