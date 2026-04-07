<?php

namespace Tests\Feature\SubscriptionType;

use App\Models\Mail;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_type_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_cannot_be_deleted_by_guest(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_subscription_type_cannot_be_deleted_by_user(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_subscription_type_with_relation_to_the_subscription_cannot_be_deleted(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory()->create(['subscription_type_id' => $subscriptionType->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('subscriptions', 1);
    }

    public function test_a_subscription_type_with_relation_to_the_mail_cannot_be_deleted(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        Mail::factory()->create(['subscription_type_id' => $subscriptionType->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('mails', 1);
    }

    public function test_a_subscription_type_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_subscription_type_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_subscription_type_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        SubscriptionType::factory(3)->create();
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->actingAs($user)->getJson($this->getApiPersonalUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $subscriptionType = SubscriptionType::find(2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_subscription_type_show_by_id_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $subscriptionType = SubscriptionType::factory()->create();
        $subscription = Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $showByIdCacheKey = $this->getShowByIdCacheKey($subscriptionType->id);
        $this->assertFalse(Cache::has($showByIdCacheKey));
        $responseApi = $this->actingAs($user)->getJson($this->getApiPersonalUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByIdCacheKey));
        $subscription->delete();
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByIdCacheKey));
    }

    public function test_a_subscription_type_show_by_code_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $subscriptionType = SubscriptionType::factory()->create();
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($subscriptionType->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $dataApi = [
            'email' => 'test_email@test.ru',
            'type'  => $subscriptionType->code,
        ];
        $responseApi = $this->actingAs($user)->postJson($this->getApiSubscriptionStoreUri(), $dataApi);
        $responseApi->assertCreated();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $subscription = Subscription::query()->first();
        $subscription->delete();
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($subscriptionType->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }
}
