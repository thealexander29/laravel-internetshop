<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shipping\UpdateRequest;
use App\Models\Shipping;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Shipping $shipping): RedirectResponse
    {
        $data = $request->validated();
        $shipping->update($data);
        return redirect()->route('shipping.show', compact('shipping'));
    }
}
