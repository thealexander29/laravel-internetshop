<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payment\AllPaymentsService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Payment $payment): RedirectResponse
    {
        $allPaymentsService = new AllPaymentsService();
        $allPaymentsService->deletePayment($payment);
        return redirect()->route('payment.index');
    }
}
