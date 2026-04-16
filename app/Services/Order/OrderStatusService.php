<?php

namespace App\Services\Order;

use App\Mail\Order\UpdateStatusMail;
use App\Models\Order;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Shipping\AbstractShippingService;
use App\Services\Shipping\ClickShippingService;
use Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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

    private function getPaymentService(): ?AbstractPaymentService
    {
        return $this->getOrderService()->getPaymentService();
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
        if (empty($this->getShippingService()?->getCode())
            || empty($this->getPaymentService()?->getCode())
            || empty($this->getPaymentStatusService()->getOrderPaymentStatus())
        ) {
            return null;
        }
        if ($currentStatus === null) {
            $currentStatus = $this->getOrderStatus();
        }
        $currentStatusInfo = $this->getStatusInfo($currentStatus);
        if ($this->isSkipStatus($currentStatusInfo) === false && $this->isLockStatus($currentStatusInfo)) {
            return null;
        }
        $nextStatusCode = $this->getStatuses()[$currentStatus]['next'] ?? null;
        if ($nextStatusCode === null) {
            return null;
        }
        $nextStatusInfo = $this->getStatusInfo($nextStatusCode);
        return $this->isSkipStatus($nextStatusInfo) ? $this->getNextStatusCode($nextStatusCode) : $nextStatusCode;
    }

    private function isSkipStatus(array $statusInfo): bool
    {
        $paymentStatus = $this->getPaymentStatusService()->getOrderPaymentStatus();
        return in_array($this->getShippingService()->getCode(), $this->getSkipShippings($statusInfo), true)
        || in_array($this->getPaymentService()->getCode(), $this->getSkipPayments($statusInfo), true)
        || in_array($paymentStatus, $this->getSkipPaymentStatuses($statusInfo), true);
    }

    private function isLockStatus(array $statusInfo): bool
    {
        return isset($statusInfo['require_payment_status'])
            && $statusInfo['require_payment_status'] !== $this->getPaymentStatusService()->getOrderPaymentStatus();
    }

    private function getSkipShippings(array $statusInfo): array
    {
        return $statusInfo['skip_shippings'] ?? [];
    }

    private function getSkipPayments(array $statusInfo): array
    {
        return $statusInfo['skip_payments'] ?? [];
    }

    private function getSkipPaymentStatuses(array $statusInfo): array
    {
        return $statusInfo['skip_payment_statuses'] ?? [];
    }

    public function dispatchSetPaymentStatus(string $paymentStatus): bool
    {
        $orderStatusInfo = $this->getStatusInfo();
        if (in_array($paymentStatus, $this->getSkipPaymentStatuses($orderStatusInfo), true) === false) {
            return true;
        }
        return $this->setNextStatus();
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
        $paymentStatusService = $this->getPaymentStatusService();
        return $this->getOrderStatus() !== $this->getDefaultStatus()
            || $paymentStatusService->getOrderPaymentStatus() !== $paymentStatusService->getDefaultStatus();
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
        if ($this->canClick() === false || $this->isOrderByAuthUser() === false || $this->canNext() === false) {
            return false;
        }
        $statusInfo = $this->getStatusInfo();
        return empty($statusInfo['need_click']) === false;
    }

    private function canClick(): bool
    {
        return $this->getShippingService()?->getCode() === ClickShippingService::CODE;
    }

    private function sendUpdateStatusMail(): void
    {
        $order = $this->getOrder();
        if (empty($order)) {
            return;
        }
        $email = $order->contact?->email;
        if ($email) {
            Mail::to($email)->send(new UpdateStatusMail($order));
        }
    }

    public function reset(): bool
    {
        DB::beginTransaction();
        $changedStatus = $this->canReset() && $this->setOrderStatus($this->getDefaultStatus());
        $paymentStatusService = $this->getPaymentStatusService();
        if ($changedStatus && $paymentStatusService->isPaid()) {
            $changedStatus = $paymentStatusService->refund();
        }
        if ($changedStatus) {
            DB::commit();
            $this->sendUpdateStatusMail();
        } else {
            DB::rollBack();
        }
        return $changedStatus;
    }

    public function complete(): bool
    {
        if ($this->canComplete() === false) {
            return false;
        }
        DB::beginTransaction();
        $changedStatus = $this->setOrderStatus($this->getCompletedStatus());
        $paymentStatusService = $this->getPaymentStatusService();
        if ($changedStatus && $paymentStatusService->isPaid() === false) {
            $changedStatus = $paymentStatusService->pay();
        }
        if ($changedStatus) {
            DB::commit();
            $this->sendUpdateStatusMail();
        } else {
            DB::rollBack();
        }
        return $changedStatus;
    }

    public function cancel(bool $checkUser = false): bool
    {
        try {
            DB::beginTransaction();
            if ($checkUser && $this->canUserCancel() === false) {
                throw new Exception('Неверный пользователь, статус заказа или оплаты');
            }
            if ($checkUser === false && $this->canCancel() === false) {
                throw new Exception('Неверный статус заказа или оплаты');
            }
            $changedStatus = $this->setOrderStatus($this->getCancelStatus());
            $paymentStatusService = $this->getPaymentStatusService();
            if ($changedStatus && $paymentStatusService->isPaid()) {
                $changedStatus = $paymentStatusService->refund();
            }
            if ($changedStatus === false) {
                throw new Exception('Не удалось отменить заказ');
            }
            DB::commit();
            $this->sendUpdateStatusMail();
            return true;
        } catch (Exception $exception) {
            DB::rollBack();
            $this->getOrderService()->addError('order_status', $exception->getMessage());
            return false;
        }
    }

    public function click(): bool
    {
        try {
            DB::beginTransaction();
            if ($this->canUserClick() === false) {
                throw new Exception('Неверный пользователь, статус заказа или оплаты');
            }
            if ($this->setNextStatus() === false) {
                throw new Exception('Не удалось отправить заказ на доставку по клику');
            }
            DB::commit();
            return true;
        } catch (Exception $exception) {
            DB::rollBack();
            $this->getOrderService()->addError('order_status', $exception->getMessage());
            return false;
        }
    }

    public function setNextStatus(): bool
    {
        if ($this->canNext() === false) {
            return false;
        }
        DB::beginTransaction();
        $nextStatusCode = $this->getNextStatusCode() ?? null;
        $changedStatus = $nextStatusCode !== null && $this->setOrderStatus($nextStatusCode);
        if ($changedStatus) {
            DB::commit();
            $this->sendUpdateStatusMail();
        } else {
            DB::rollBack();
        }
        return $changedStatus;
    }
}
