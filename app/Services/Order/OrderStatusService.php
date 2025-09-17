<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Shipping\AbstractShippingService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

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

    private function getPaymentStatusService(): PaymentStatusService
    {
        return $this->getOrderService()->getPaymentStatusService();
    }

    private function getOrder(): ?Order
    {
        return $this->getOrderService()->getOrder();
    }

    public function getOrderStatus(): ?string
    {
        return $this->getOrder()->status ?? null;
    }

    private function setOrderStatus(string $status): bool
    {
        $order = $this->getOrder();
        return $order && $order->update([
            'status' => $status,
        ]);
    }

    private function isOrderByAuthUser(): bool
    {
        $order = $this->getOrder();
        return $order && $order->isAuthUser();
    }

    private function getShippingService(): ?AbstractShippingService
    {
        return $this->getOrderService()->getShippingService();
    }

    private function getStatuses(): array
    {
        return $this->getConfig()['statuses'] ?? [];
    }

    public function getStatusInfo(?string $status = null): array
    {
        if ($status === null) {
            $status = $this->getOrderStatus();
        }
        if ($status === null) {
            return [];
        }
        return $this->getStatuses()[$status] ?? [];
    }

    public function getNextStatusCode(?string $currentStatus = null): ?string
    {
        if ($currentStatus === null) {
            $currentStatus = $this->getOrderStatus();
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
        $paymentStatusService = $this->getPaymentStatusService();
        if ($paymentStatusService->isPaid() === false && $paymentStatusService->canPay() === false) {
            return false;
        }
        return in_array($this->getOrderStatus(), [
            $this->getCompletedStatus(),
            $this->getCancelStatus(),
            $this->getErrorStatus(),
        ], true) === false;
    }

    public function canCancel(): bool
    {
        return in_array($this->getOrderStatus(), [
            $this->getCompletedStatus(),
            $this->getCancelStatus(),
        ], true) === false;
    }

    public function canUserCancel(): bool
    {
        return $this->isOrderByAuthUser() && $this->canCancel();
    }

    public function canUserClick(): bool
    {
        if ($this->isOrderByAuthUser() === false || $this->canNext() === false) {
            return false;
        }
        $statusInfo = $this->getStatusInfo();
        return empty($statusInfo['need_click']) === false;
    }

    public function reset(): bool
    {
        return $this->canReset() && $this->setOrderStatus($this->getDefaultStatus());
    }

    public function complete(): bool
    {
        if ($this->canComplete() === false) {
            return false;
        }
        DB::beginTransaction();
        $changedStatus = $this->setOrderStatus($this->getCompletedStatus());
        if ($changedStatus) {
            $changedStatus = $this->getPaymentStatusService()->pay();
        }
        if ($changedStatus) {
            DB::commit();
        } else {
            DB::rollBack();
        }
        return $changedStatus;
    }

    public function cancel(bool $checkUser = false): bool
    {
        if ($checkUser && $this->canUserCancel() === false || $this->canCancel() === false) {
            return false;
        }
        $changedStatus = $this->setOrderStatus($this->getCancelStatus());
        if ($changedStatus) {
            $this->getPaymentStatusService()->refund();
        }
        return $changedStatus;
    }

    public function click(bool $checkUser = false): bool
    {
        if ($checkUser && $this->canUserClick() === false) {
            return false;
        }
        return $this->setNextStatus();
    }

    public function setNextStatus(): bool
    {
        if ($this->canNext() === false) {
            return false;
        }
        $nextStatusCode = $this->getNextStatusCode() ?? null;
        return $nextStatusCode !== null && $this->setOrderStatus($nextStatusCode);
    }
}
