<?php

namespace App\Services\Order;

interface PaymentStatusServiceInterface
{
    public function getOrderPaymentStatus(): ?string;

    public function getStatusInfo(?string $status = null): array;

    public function getPaidStatus(): string;

    public function getDefaultStatus(): string;

    public function isPaid(): bool;

    public function canPay(): bool;

    public function canUserPay(): bool;

    public function canRefund(): bool;

    public function pay(bool $checkUser = false): bool;

    public function refund(): bool;
}
