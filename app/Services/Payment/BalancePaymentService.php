<?php

namespace App\Services\Payment;

class BalancePaymentService extends AbstractPaymentService
{
    public function getCode(): string
    {
        return 'balance';
    }
}
