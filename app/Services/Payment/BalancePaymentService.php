<?php

namespace App\Services\Payment;

class BalancePaymentService extends AbstractPaymentService
{
    public function getCode(): string
    {
        return 'balance';
    }

    public function canUserPay(): bool
    {
        if ($this->canPay() === false) {
            return false;
        }
        $orderService = $this->getOrderService();
        $order = $orderService->getOrder();
        return $order && $order->user->balance >= $orderService->getTotal();
    }
}
