<?php

namespace Tests\Feature\SubscriptionType;

use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_type_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirect($this->getShowUri($subscriptionType->id));
        $updatedSubscriptionType = SubscriptionType::query()->find($subscriptionType->id);
        $this->assertEquals($subscriptionType->id, $updatedSubscriptionType->id);
        $this->assertEquals($data['title'], $updatedSubscriptionType->title);
        $this->assertEquals($data['code'], $updatedSubscriptionType->code);
    }

    public function test_a_subscription_type_cannot_be_updated_by_guest(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_code',
        ];
        $response = $this->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_type_cannot_be_updated_by_user(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_type_with_empty_data_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id));
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
    }

    public function test_a_subscription_type_with_empty_title_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'subscription_type_id' => $subscriptionType->id,
            'title'                => '',
            'code'                 => $subscriptionType->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_subscription_type_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'subscription_type_id' => $subscriptionType->id,
            'title'                => 123,
            'code'                 => $subscriptionType->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_subscription_type_with_empty_code_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'subscription_type_id' => $subscriptionType->id,
            'title'                => $subscriptionType->title,
            'code'                 => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_subscription_type_with_invalid_type_of_code_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'subscription_type_id' => $subscriptionType->id,
            'title'                => $subscriptionType->title,
            'code'                 => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_subscription_type_with_invalid_value_of_code_cannot_be_updated(): void
    {
        SubscriptionType::query()->create([
            'title' => 'Test subscription type',
            'code'  => 'test_code',
        ]);
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'subscription_type_id' => $subscriptionType->id,
            'title'                => $subscriptionType->title,
            'code'                 => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($subscriptionType->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_subscription_type_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_subscription_type_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
