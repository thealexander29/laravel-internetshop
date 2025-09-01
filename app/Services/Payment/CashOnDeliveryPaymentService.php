<?php

namespace App\Services\Payment;

class CashOnDeliveryPaymentService extends AbstractPaymentService
{
    public function getCode(): string
    {
        return 'cod';
    }

    public function isDefault(): bool
    {
        return true;
    }
}
