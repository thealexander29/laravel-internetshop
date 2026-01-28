<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntityFilterRequest;
use App\Models\Payment;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(EntityFilterRequest $request): View
    {
        $data = Payment::getData($request);
        $payments = Payment::getByData($data);
        return view('payment.index', compact('data', 'payments'));
    }
}
