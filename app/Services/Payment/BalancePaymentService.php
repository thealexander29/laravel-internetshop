<?php

namespace App\Services\Payment;

use Exception;

class BalancePaymentService extends AbstractPaymentService
{
    public const CODE = 'balance';

    public function getCode(): string
    {
        return self::CODE;
    }

    public function canPay(): bool
    {
        $orderService = $this->getOrderService();
        $order = $orderService->getOrder();
        return $order && $order->user->balance >= $orderService->getTotal();
    }

    public function canUserPay(): bool
    {
        if ($this->canPay() === false) {
            return false;
        }
        return true;
    }

    /**
     * @throws Exception
     */
    public function preparePay(): bool
    {
        if ($this->canPay() === false) {
            throw new Exception('Недостаточно баланса!');
        }
        return true;
    }

    public function pay(): bool
    {
        if (parent::pay() === false) {
            return false;
        }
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
