<?php

namespace App\Services\Payment;

class AllPaymentsService
{
    private array $payments;

    public function __construct()
    {
        $this->payments = [
            'cod'     => new CashOnDeliveryPaymentService(),
            'balance' => new BalancePaymentService(),
        ];
    }

    public function getPayments(): array
    {
        return $this->payments;
    }

    public function getPaymentByCode(string $code): ?AbstractPaymentService
    {
        return $this->payments[$code] ?? null;
    }
}
