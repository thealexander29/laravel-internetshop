<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Shipping\AbstractShippingService;
use Illuminate\Support\Facades\Config;
use function Laravel\Prompts\select;

class PaymentStatusService implements PaymentStatusServiceInterface
{
    const CONFIG_NAME = 'payment_status';
    private OrderService $orderService;

    private array $config = [];

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
        $this->initConfig();
    }

    private function initConfig(): void
    {
        $this->config = Config::get(self::CONFIG_NAME) ?? [];
    }

    private function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
    }

    private function getOrderService(): OrderService
    {
        return $this->orderService;
    }

    private function getOrderStatusService(): OrderStatusService
    {
        return $this->getOrderService()->getOrderStatusService();
    }

    private function getOrder(): ?Order
    {
        return $this->getOrderService()->getOrder();
    }

    private function getOrderStatus(): ?string
    {
        return $this->getOrder()->status ?? null;
    }

    private function getOrderPaymentStatus(): ?string
    {
        return $this->getOrder()->payment_status ?? null;
    }

    private function getStatuses(): array
    {
        return $this->getConfig()['statuses'] ?? [];
    }

    public function getStatusInfo(string $status): array
    {
        return $this->getStatuses()[$status] ?? [];
    }

    public function getPaidStatus(): string
    {
        return $this->getConfig()['paid_status'] ?? '';
    }

    public function getDefaultStatus(): string
    {
        return $this->getConfig()['default_status'] ?? '';
    }

    public function canPay(): bool
    {
        return $this->getOrderPaymentStatus() !== $this->getPaidStatus()
            && $this->getOrderStatus() !== $this->getOrderStatusService()->getCancelStatus();
    }

    public function canRefund(): bool
    {
        return $this->getOrderPaymentStatus() !== $this->getDefaultStatus()
            && $this->getOrderStatus() !== $this->getOrderStatusService()->getCompletedStatus();
    }
}
