<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\UpdateRequest;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Payment $payment): RedirectResponse
    {
        $data = $request->validated();
        $payment->update($data);
        return redirect()->route('payment.show', compact('payment'));
    }
}
