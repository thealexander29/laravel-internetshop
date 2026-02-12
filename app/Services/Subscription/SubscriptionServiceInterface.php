<?php

namespace App\Services\Subscription;

use App\Models\Subscription;

interface SubscriptionServiceInterface
{
    public function getSubscription(): ?Subscription;

    public function storeSubscription(array $data): Subscription|false;

    public function deleteSubscription(): bool;
}
