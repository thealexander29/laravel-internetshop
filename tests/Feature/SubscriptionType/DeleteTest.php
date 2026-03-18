<?php

namespace Tests\Feature\SubscriptionType;

use App\Models\Mail;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
}
