<?php

namespace App\Services\Payment;

use App\Models\Payment;

interface PaymentServiceInterface
{
    public function getCode();

    public function getPayment(): Payment;

    public function setPayment(Payment $payment): void;

    public function isDefault();

    public function isValid(): bool;
}
