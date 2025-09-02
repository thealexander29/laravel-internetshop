<?php

namespace App\Services\Payment;

use App\Services\Order\OrderService;

class AllPaymentsService
{
    private array $payments;

    public function __construct(OrderService $orderService)
    {
        $this->payments = [
            'cod'     => new CashOnDeliveryPaymentService($orderService),
            'balance' => new BalancePaymentService($orderService),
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
