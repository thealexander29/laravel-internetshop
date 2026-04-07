<?php

namespace Tests\Feature\API\Subscription;

use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'email' => 'test_email@test.ru',
            'type'  => $subscriptionType->code,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $subscription = Subscription::query()->first();
        $this->assertEquals($data['email'], $subscription->email);
        $this->assertEquals($data['type'], $subscription->type);
        $response->assertExactJson([
            'data' => [
                'id'    => $subscription->id,
                'email' => $subscription->email,
                'code'  => $subscription->code,
                'type'  => $subscription->type,
                'title' => $subscription->title,
            ],
        ]);
    }

    public function test_a_subscription_with_same_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory()->create([
            'email'                => 'test_email@test.ru',
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $data = [
            'email' => 'test_email@test.ru',
            'type'  => $subscriptionType->code,
        ];
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $subscription = Subscription::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonSubscription($subscription),
        ]);
    }

    public function test_a_subscription_with_relations_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'email' => $user->email,
            'type'  => $subscriptionType->code,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $subscription = Subscription::query()->first();
        $this->assertEquals($data['email'], $subscription->email);
        $this->assertEquals($data['type'], $subscription->type);
        $response->assertExactJson([
            'data' => $this->makeJsonSubscription($subscription),
        ]);
    }

    public function test_a_subscription_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->postJson($this->getStoreUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
            'type',
        ]);
    }

    public function test_a_subscription_with_empty_email_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'email' => '',
            'type'  => $subscriptionType->code,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
        ]);
    }

    public function test_a_subscription_with_invalid_type_of_email_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'email' => 123,
            'type'  => $subscriptionType->code,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
        ]);
    }

    public function test_a_subscription_with_invalid_value_format_of_email_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'email' => 'test_email',
            'type'  => $subscriptionType->code,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
        ]);
    }

    public function test_a_subscription_with_empty_type_cannot_be_stored(): void
    {
        $data = [
            'email' => 'test_email@test.ru',
            'type'  => '',
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'type',
        ]);
    }

    public function test_a_subscription_with_invalid_type_of_type_cannot_be_stored(): void
    {
        $data = [
            'email' => 'test_email@test.ru',
            'type'  => 123,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'type',
        ]);
    }

    public function test_a_subscription_with_invalid_value_of_type_cannot_be_stored(): void
    {
        $data = [
            'email' => 'test_email@test.ru',
            'type'  => 'test_type',
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
        ]);
    }

    public function test_a_subscription_type_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $subscriptionTypeShowByCodeCacheKey = $this->getSubscriptionTypeShowByCodeCacheKey($subscriptionType->code);
        $this->assertEmpty(Cache::get($subscriptionTypeShowByCodeCacheKey));
        $data = [
            'email' => 'test_email@test.ru',
            'type'  => $subscriptionType->code,
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertNotEmpty(Cache::get($subscriptionTypeShowByCodeCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($subscriptionTypeShowByCodeCacheKey));
    }
}
