<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\UpdateRequest;
use App\Models\Payment;
use App\Services\Payment\AllPaymentsService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Payment $payment): RedirectResponse
    {
        $data = $request->validated();
        $allPaymentsService = new AllPaymentsService();
        $allPaymentsService->updatePayment($payment, $data);
        return redirect()->route('payment.show', compact('payment'));
    }
}
