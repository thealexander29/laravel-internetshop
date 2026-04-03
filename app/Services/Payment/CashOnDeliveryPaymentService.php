<?php

namespace App\Services\Payment;

class CashOnDeliveryPaymentService extends AbstractPaymentService
{
    public const CODE = 'cod';

    public function getCode(): string
    {
        return self::CODE;
    }

    public function isDefault(): bool
    {
        return true;
    }
}
