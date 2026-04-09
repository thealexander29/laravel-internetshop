<?php

namespace Tests\Unit\Models;

use App\Http\Filters\SubscriptionFilter;
use App\Models\Subscription;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubscriptionType;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_is_model(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $subscription = Subscription::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $this->assertInstanceOf(Subscription::class, $subscription);
    }

    public function test_a_subscription_can_get_service(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $subscription = Subscription::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $subscriptionService = $subscription->getService();
        $this->assertInstanceOf(SubscriptionService::class, $subscriptionService);
    }

    public function test_a_model_subscription_can_get_filter(): void
    {
        $subscriptionFilter = Subscription::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(SubscriptionFilter::class, $subscriptionFilter);
    }

    public function test_a_subscription_has_subscription_type(): void
    {
        $createdSubscriptionType = SubscriptionType::factory()->create();
        $subscriptionType = SubscriptionType::find($createdSubscriptionType->id);
        $subscription = Subscription::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $this->assertEquals($subscriptionType, $subscription->subscriptionType);
        $this->assertInstanceOf(SubscriptionType::class, $subscription->subscriptionType);
    }

    public function test_a_subscription_can_get_subscription_type(): void
    {
        $createdSubscriptionType = SubscriptionType::factory()->create();
        $subscriptionType = SubscriptionType::find($createdSubscriptionType->id);
        $subscription = Subscription::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $this->assertEquals($subscriptionType, $subscription->getSubscriptionType());
        $this->assertInstanceOf(SubscriptionType::class, $subscription->getSubscriptionType());
    }

    public function test_a_subscription_can_get_type_attribute(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $subscription = Subscription::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $this->assertEquals($subscriptionType->code, $subscription->type);
    }

    public function test_a_subscription_can_get_title_attribute(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $subscription = Subscription::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $this->assertEquals($subscriptionType->title, $subscription->title);
    }
}
