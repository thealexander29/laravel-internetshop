<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Services\Order\OrderService;
use Illuminate\Support\Facades\Config;

abstract class AbstractPaymentService implements InterfacePaymentService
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
        $config = $this->getConfig();
        $shippingCode = $this->getOrderService()->getShippingService()->getCode();
        if (is_array($config['exclude_shippings']) && in_array($shippingCode, $config['exclude_shippings'], true)) {
            return false;
        }
        return true;
    }
}
