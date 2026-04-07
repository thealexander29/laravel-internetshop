<?php

namespace Tests\Feature\API\Subscription;

use App\Models\Subscription;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'subscriptions';
    protected const STORE_URI = '/api/subscriptions';
    protected const DELETE_URI_TEMPLATE = '/api/subscriptions/{code}';
    protected const SUBSCRIPTION_TYPE_SHOW_BY_CODE_CACHE_KEY_TEMPLATE = 'subscription_type:show_by_code:{code}';


    protected function getStoreUri(): string
    {
        return self::STORE_URI;
    }

    protected function getDeleteUri(string $code): string
    {
        return str_replace('{code}', $code, self::DELETE_URI_TEMPLATE);
    }

    protected function getSubscriptionTypeShowByCodeCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SUBSCRIPTION_TYPE_SHOW_BY_CODE_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonSubscription(?Subscription $subscription): ?array
    {
        return $subscription ? [
            'id'    => $subscription->id,
            'email' => $subscription->email,
            'code'  => $subscription->code,
            'type'  => $subscription->type,
            'title' => $subscription->title,
        ] : null;
    }
}
