<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Payment $payment): RedirectResponse
    {
        $payment->delete();
        return redirect()->route('payment.index');
    }
}
