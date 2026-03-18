<?php

namespace Tests\Feature\SubscriptionType;

use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_type_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($subscriptionType->id));
        $response->assertOk();
        $response->assertViewIs('subscription_type.show');
        $response->assertViewHas('subscriptionType', $subscriptionType);
        $response->assertSeeHtml($this->getEditUri($subscriptionType->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($subscriptionType->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($subscriptionType->id);
        $response->assertSeeText($subscriptionType->title);
        $response->assertSeeText($subscriptionType->code);
        $response->assertSeeText($subscriptionType->created_at);
        $response->assertSeeText($subscriptionType->updated_at);
    }

    public function test_a_subscription_type_show_cannot_be_viewed_by_guest(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->get($this->getShowUri($subscriptionType->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_type_show_cannot_be_viewed_by_user(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($subscriptionType->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_type_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_subscription_type_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
