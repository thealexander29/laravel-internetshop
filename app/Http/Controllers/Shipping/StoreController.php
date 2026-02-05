<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shipping\StoreRequest;
use App\Services\Shipping\AllShippingsService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $allShippingsService = new AllShippingsService();
        $allShippingsService->storeShipping($data);
        return redirect()->route('shipping.index');
    }
}
