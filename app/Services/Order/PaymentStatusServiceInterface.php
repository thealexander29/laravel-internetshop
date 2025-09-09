<?php

namespace App\Services\Order;

interface PaymentStatusServiceInterface
{
    public function getStatusInfo(string $status): array;

    public function getPaidStatus(): string;

    public function getDefaultStatus(): string;

    public function canPay(): bool;

    public function canRefund(): bool;
}
