<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use App\Services\Shipping\AllShippingsService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Shipping $shipping): RedirectResponse
    {
        $allShippingsService = new AllShippingsService();
        $allShippingsService->deleteShipping($shipping);
        return redirect()->route('shipping.index');
    }
}
