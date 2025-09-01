<?php

namespace App\Services\Payment;

abstract class AbstractPaymentService implements InterfacePaymentService
{
    public function isDefault(): bool
    {
        return false;
    }
}
