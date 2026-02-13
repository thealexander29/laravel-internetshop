<?php

namespace App\Services\SubscriptionType;

use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\Database\Eloquent\Collection;

interface SubscriptionTypeServiceInterface
{
    public function storeSubscriptionType(array $data): SubscriptionType|false;

    public function updateSubscriptionType(SubscriptionType $subscriptionType, array $data): SubscriptionType;

    public function deleteSubscriptionType(SubscriptionType $subscriptionType): bool;

    public function getSubscriptionTypes(): Collection;

    public function getSubscriptionTypeById(int $id): ?SubscriptionType;

    public function getSubscriptionTypeByCode(string $code): ?SubscriptionType;

    public function getSubscriptionTypeBySubscription(Subscription $subscription): ?SubscriptionType;
}
