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

    public function canPay(): bool;

    public function canUserPay(): bool;

    public function preparePay(): bool;

    public function pay(): bool;

    public function canRefund(): bool;

    public function refund(): bool;
}
