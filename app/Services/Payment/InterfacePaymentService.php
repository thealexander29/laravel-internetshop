<?php

namespace App\Services\Payment;

interface InterfacePaymentService
{
    public function getCode();

    public function isDefault();
}
