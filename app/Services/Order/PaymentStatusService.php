<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Payment\AbstractPaymentService;
use Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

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

    public function getOrderPaymentStatus(): ?string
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

    public function isPaid(): bool
    {
        return $this->getOrderPaymentStatus() === $this->getPaidStatus();
    }

    public function canPay(bool $ignorePaymentService = false): bool
    {
        return $this->getOrderPaymentStatus() !== $this->getPaidStatus()
            && ($ignorePaymentService || $this->getPaymentService()?->canPay())
            && $this->getOrderStatus() !== $this->getOrderStatusService()->getCancelStatus();
    }

    public function canUserPay(bool $ignorePaymentService = false): bool
    {
        return $this->isOrderByAuthUser()
            && ($ignorePaymentService || $this->getPaymentService()?->canUserPay())
            && $this->canPay($ignorePaymentService);
    }

    public function canRefund(): bool
    {
        return $this->getOrderPaymentStatus() !== $this->getDefaultStatus()
            && $this->getPaymentService()?->canRefund()
            && $this->getOrderStatus() !== $this->getOrderStatusService()->getCompletedStatus();
    }

    public function pay(bool $checkUser = false): bool
    {
        try {
            DB::beginTransaction();
            $paymentService = $this->getPaymentService();
            if ($paymentService === null) {
                throw new Exception('Неверный способ оплаты');
            }
            if ($paymentService->preparePay() === false) {
                throw new Exception('Невозможно оплатить заказ выбранным способом оплаты');
            }
            if ($checkUser && $this->canUserPay(true) === false) {
                throw new Exception('Неверный пользователь, статус заказа или оплаты');
            }
            if ($checkUser === false && $this->canPay(true) === false) {
                throw new Exception('Неверный статус заказа или оплаты');
            }
            if ($paymentService->pay() === false) {
                throw new Exception('Не удалось осуществить оплату');
            }
            if ($this->setOrderPaymentStatus($this->getPaidStatus()) === false) {
                throw new Exception('Не удалось изменить статус оплаты');
            }
            $orderStatusService = $this->getOrderStatusService();
            if ($orderStatusService->dispatchSetPaymentStatus($this->getPaidStatus()) === false) {
                throw new Exception('Не удалось пройти по цепочке статусов заказов');
            }
            DB::commit();
            return true;
        } catch (Exception $exception) {
            DB::rollBack();
            $this->getOrderService()->addError('payment_id', $exception->getMessage());
            return false;
        }
    }

    public function refund(): bool
    {
        try {
            DB::beginTransaction();
            $paymentService = $this->getPaymentService();
            if ($paymentService === null) {
                throw new Exception('Неверный способ оплаты');
            }
            if ($this->canRefund() === false) {
                throw new Exception('Неверный статус заказа или оплаты');
            }
            if ($paymentService->refund() === false) {
                throw new Exception('Не удалось вернуть оплату');
            }
            if ($this->setOrderPaymentStatus($this->getDefaultStatus()) === false) {
                throw new Exception('Не удалось пройти по цепочке статусов заказов');
            }
            DB::commit();
            return true;
        } catch (Exception $exception) {
            DB::rollBack();
            $this->getOrderService()->addError('payment_id', $exception->getMessage());
            return false;
        }
    }
}
