<?php

namespace App\Services\Payment;

use App\Services\Order\OrderService;
use Illuminate\Support\Facades\Config;

abstract class AbstractPaymentService implements InterfacePaymentService
{
    private OrderService $orderService;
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
}
