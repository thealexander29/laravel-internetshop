<?php

namespace Tests\Feature\SubscriptionType;

use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_type_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($subscriptionType->id));
        $response->assertOk();
        $response->assertViewIs('subscription_type.edit');
        $response->assertViewHas('subscriptionType', $subscriptionType);
        $response->assertSeeText('Редактировать тип подписки');
        $response->assertSeeHtml($this->getUpdateUri($subscriptionType->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('code');
        $response->assertSeeHtml($subscriptionType->title);
        $response->assertSeeHtml($subscriptionType->code);
    }

    public function test_a_subscription_type_cannot_be_edited_by_guest(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->get($this->getEditUri($subscriptionType->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_type_cannot_be_edited_by_user(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($subscriptionType->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_type_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_subscription_type_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
