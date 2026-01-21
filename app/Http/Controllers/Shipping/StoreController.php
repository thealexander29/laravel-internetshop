<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shipping\StoreRequest;
use App\Models\Shipping;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Shipping::query()->firstOrCreate($data);
        return redirect()->route('shipping.index');
    }
}
