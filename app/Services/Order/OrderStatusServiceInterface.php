<?php

namespace App\Services\Order;

interface OrderStatusServiceInterface
{
    public function getStatusInfo(?string $status = null): array;

    public function getNextStatusCode(?string $currentStatus = null): ?string;

    public function getDefaultStatus(): string;

    public function getCompletedStatus(): string;

    public function getCancelStatus(): string;

    public function getErrorStatus(): string;

    public function canNext(): bool;

    public function canReset(): bool;

    public function canComplete(): bool;

    public function canCancel(): bool;

    public function canUserClick(): bool;

    public function canUserCancel(): bool;
}
