<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Shipping $shipping): View
    {
        return view('shipping.edit', compact('shipping'));
    }
}
