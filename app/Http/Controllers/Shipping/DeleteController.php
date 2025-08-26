<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Shipping $shipping): RedirectResponse
    {
        $shipping->delete();
        return redirect()->route('shipping.index');
    }
}
