<?php

namespace App\Services\Order;

interface OrderStatusServiceInterface
{
    public function getOrderStatus(): ?string;

    public function getStatusInfo(?string $status = null): array;

    public function getNextStatusCode(?string $currentStatus = null): ?string;

    public function dispatchSetPaymentStatus(string $paymentStatus): bool;

    public function getDefaultStatus(): string;

    public function getCompletedStatus(): string;

    public function getCancelStatus(): string;

    public function getErrorStatus(): string;

    public function canNext(): bool;

    public function canReset(): bool;

    public function canComplete(): bool;

    public function canCancel(): bool;

    public function canUserCancel(): bool;

    public function canUserClick(): bool;

    public function reset(): bool;

    public function complete(): bool;

    public function cancel(bool $checkUser = false): bool;

    public function click(bool $checkUser = false): bool;

    public function setNextStatus(): bool;
}
