<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Payment $payment): View
    {
        return view('payment.edit', compact('payment'));
    }
}
