<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $payments = Payment::all();
        return view('payment.index', compact('payments'));
    }
}
