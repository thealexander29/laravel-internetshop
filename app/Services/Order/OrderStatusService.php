<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Shipping\AbstractShippingService;
use Illuminate\Support\Facades\Config;

class OrderStatusService implements OrderStatusServiceInterface
{
    const CONFIG_NAME = 'order_status';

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

    private function getOrder(): ?Order
    {
        return $this->getOrderService()->getOrder();
    }

    private function getOrderStatus(): ?string
    {
        return $this->getOrder()->status ?? null;
    }

    private function getShippingService(): ?AbstractShippingService
    {
        return $this->getOrderService()->getShippingService();
    }

    private function getStatuses(): array
    {
        return $this->getConfig()['statuses'] ?? [];
    }

    public function getStatusInfo(string $status): array
    {
        return $this->getStatuses()[$status] ?? [];
    }

    public function getNextStatusCode(?string $currentStatus = null): ?string
    {
        if ($currentStatus === null) {
            $currentStatus = $this->getOrder()->status;
        }
        $nextStatusCode = $this->getStatuses()[$currentStatus]['next'] ?? null;
        if ($nextStatusCode === null || empty($this->getShippingService()?->getCode())) {
            return null;
        }
        $nextStatus = $this->getStatusInfo($nextStatusCode);
        if (empty($nextStatus['skip_shippings'])) {
            return $nextStatusCode;
        }
        return in_array($this->getShippingService()->getCode(), $nextStatus['skip_shippings'], true)
            ? $this->getNextStatusCode($nextStatusCode)
            : $nextStatusCode;
    }

    public function getDefaultStatus(): string
    {
        return $this->getConfig()['default_status'] ?? '';
    }

    public function getCompletedStatus(): string
    {
        return $this->getConfig()['complete_status'] ?? '';
    }

    public function getCancelStatus(): string
    {
        return $this->getConfig()['cancel_status'] ?? '';
    }

    public function getErrorStatus(): string
    {
        return $this->getConfig()['error_status'] ?? '';
    }

    public function canNext(): bool
    {
        return $this->getNextStatusCode() !== null;
    }

    public function canReset(): bool
    {
        return $this->getOrderStatus() !== $this->getDefaultStatus();
    }

    public function canComplete(): bool
    {
        return in_array($this->getOrderStatus(), [
                $this->getCompletedStatus(),
                $this->getCancelStatus(),
                $this->getErrorStatus(),
            ], true) === false;
    }

    public function canCancel(): bool
    {
        return $this->getOrderStatus() !== $this->getCancelStatus();
    }
}
