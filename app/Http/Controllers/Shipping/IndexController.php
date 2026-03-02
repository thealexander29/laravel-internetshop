<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntityFilterRequest;
use App\Models\Shipping;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(EntityFilterRequest $request): View|RedirectResponse
    {
        $data = Shipping::getData($request);
        if (Shipping::isValidData($data) === false) {
            return redirect()->route('shipping.index');
        }
        $shippings = Shipping::getByData($data);
        return view('shipping.index', compact('data', 'shippings'));
    }
}
