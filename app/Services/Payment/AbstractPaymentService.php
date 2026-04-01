<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Services\Order\OrderService;
use Illuminate\Support\Facades\Config;

abstract class AbstractPaymentService implements PaymentServiceInterface
{
    private OrderService $orderService;
    private Payment $payment;
    private array $config = [];

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
        $this->initConfig();
    }

    protected function getOrderService(): OrderService
    {
        return $this->orderService;
    }

    public function getPayment(): Payment
    {
        return $this->payment;
    }

    public function setPayment(Payment $payment): void
    {
        $this->payment = $payment;
    }

    protected function initConfig(): void
    {
        $this->config = Config::get("payment.{$this->getCode()}") ?? [];
    }

    protected function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
    }

    public function isDefault(): bool
    {
        $config = $this->getConfig();
        return $config['is_default'] ?? false;
    }

    public function isValid(): bool
    {
        $cart = $this->getOrderService()->getCartService()->getCart();
        if (empty($cart)) {
            return false;
        }
        $shippingCode = $this->getOrderService()->getShippingService()?->getCode();
        if (empty($shippingCode)) {
            return false;
        }
        if (in_array($shippingCode, $this->getExcludedShippings(), true)) {
            return false;
        }
        return true;
    }

    private function getExcludedShippings(): array
    {
        $config = $this->getConfig();
        return $config['excluded_shippings'] ?? [];
    }

    public function canPay(): bool
    {
        return true;
    }

    public function canUserPay(): bool
    {
        return false;
    }

    public function preparePay(): bool
    {
        return true;
    }

    public function pay(): bool
    {
        if ($this->canPay() === false) {
            return false;
        }
        return true;
    }

    public function canRefund(): bool
    {
        return true;
    }

    public function refund(): bool
    {
        if ($this->canRefund() === false) {
            return false;
        }
        return true;
    }
}
