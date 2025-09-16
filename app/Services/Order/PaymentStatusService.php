<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Payment\AbstractPaymentService;
use Illuminate\Support\Facades\Config;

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

    private function getPaymentService(): ?AbstractPaymentService
    {
        return $this->getOrderService()->getPaymentService();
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
        return $this->getOrderStatusService()->getOrderStatus();
    }

    private function isOrderByAuthUser(): bool
    {
        $order = $this->getOrder();
        return $order && $order->isAuthUser();
    }

    private function getOrderPaymentStatus(): ?string
    {
        return $this->getOrder()->payment_status ?? null;
    }

    private function setOrderPaymentStatus(string $paymentStatus): bool
    {
        $order = $this->getOrder();
        return $order && $order->update([
            'payment_status' => $paymentStatus,
        ]);
    }

    private function getStatuses(): array
    {
        return $this->getConfig()['statuses'] ?? [];
    }

    public function getStatusInfo(?string $status = null): array
    {
        if ($status === null) {
            $status = $this->getOrderPaymentStatus();
        }
        if ($status === null) {
            return [];
        }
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
            && $this->getPaymentService()?->canPay()
            && $this->getOrderStatus() !== $this->getOrderStatusService()->getCancelStatus();
    }

    public function canUserPay(): bool
    {
        return $this->isOrderByAuthUser()
            && $this->canPay();
    }

    public function canRefund(): bool
    {
        return $this->getOrderPaymentStatus() !== $this->getDefaultStatus()
            && $this->getPaymentService()?->canRefund()
            && $this->getOrderStatus() !== $this->getOrderStatusService()->getCompletedStatus();
    }

    public function pay(bool $checkUser = false): bool
    {
        if ($checkUser && $this->canUserPay() === false || $this->canPay() === false) {
            return false;
        }
        return $this->getPaymentService()?->pay() && $this->setOrderPaymentStatus($this->getPaidStatus());
    }

    public function refund(): bool
    {
        return $this->getPaymentService()?->refund() && $this->setOrderPaymentStatus($this->getDefaultStatus());
    }
}
