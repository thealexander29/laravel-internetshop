<?php

namespace Tests\Unit\Models;

use App\Models\Mail;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SubscriptionTypeTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_type_is_model(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $this->assertInstanceOf(SubscriptionType::class, $subscriptionType);
    }

    public function test_a_subscription_type_has_subscriptions(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory(2)->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $subscriptions = Subscription::query()->where('subscription_type_id', $subscriptionType->id)->get();
        $this->assertEquals($subscriptions, $subscriptionType->subscriptions);
        $this->assertInstanceOf(Collection::class, $subscriptionType->subscriptions);
    }

    public function test_a_subscription_type_has_mails(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        Mail::factory(2)->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $mails = Mail::query()->where('subscription_type_id', $subscriptionType->id)->get();
        $this->assertEquals($mails, $subscriptionType->mails);
        $this->assertInstanceOf(Collection::class, $subscriptionType->mails);
    }
}
