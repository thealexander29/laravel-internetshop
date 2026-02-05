<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StoreRequest;
use App\Services\Payment\AllPaymentsService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $allPaymentsService = new AllPaymentsService();
        $allPaymentsService->storePayment($data);
        return redirect()->route('payment.index');
    }
}
