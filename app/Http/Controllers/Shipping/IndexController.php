<?php

namespace App\Http\Controllers\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Shipping;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Shipping::getData($request);
        $shippings = Shipping::getByData($data);
        return view('shipping.index', compact('data', 'shippings'));
    }
}
