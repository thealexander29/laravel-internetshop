<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntityFilterRequest;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(EntityFilterRequest $request): View|RedirectResponse
    {
        $data = Payment::getData($request);
        if (Payment::isValidData($data) === false) {
            return redirect()->route('payment.index');
        }
        $payments = Payment::getByData($data);
        return view('payment.index', compact('data', 'payments'));
    }
}
