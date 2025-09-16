<?php

namespace App\Services\Payment;

use Exception;

class BalancePaymentService extends AbstractPaymentService
{
    public function getCode(): string
    {
        return 'balance';
    }

    public function canPay(): bool
    {
        $orderService = $this->getOrderService();
        $order = $orderService->getOrder();
        return $order && $order->user->balance >= $orderService->getTotal();
    }

    public function pay(): bool
    {
        $orderService = $this->getOrderService();
        $order = $orderService->getOrder();
        $user = $order?->user;
        return $user && $user->decreaseBalance($orderService->getTotal());
    }

    public function refund(): bool
    {
        if (parent::refund() === false) {
            return false;
        }
        $orderService = $this->getOrderService();
        $order = $orderService->getOrder();
        $user = $order?->user;
        return $user && $user->increaseBalance($orderService->getTotal());
    }
}
