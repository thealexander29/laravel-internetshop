<?php

namespace App\Services\Shipping;

use App\Models\Shipping;
use App\Services\Order\OrderService;
use Illuminate\Support\Facades\Config;

abstract class AbstractShippingService implements ShippingServiceInterface
{
    private OrderService $orderService;
    private Shipping $shipping;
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

    public function getShipping(): Shipping
    {
        return $this->shipping;
    }

    public function setShipping(Shipping $shipping): void
    {
        $this->shipping = $shipping;
    }

    protected function initConfig(): void
    {
        $this->config = Config::get("shipping.{$this->getCode()}") ?? [];
    }

    protected function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
    }

    public function getCost(): float
    {
        return 0;
    }

    public function isDefault(): bool
    {
        $config = $this->getConfig();
        return $config['is_default'] ?? false;
    }

    public function needAddress(): bool
    {
        $config = $this->getConfig();
        return $config['need_address'] ?? false;
    }

    public function isValid(): bool
    {
        $cart = $this->getOrderService()->getCartService()->getCart();
        if (empty($cart)) {
            return false;
        }
        return true;
    }
}
