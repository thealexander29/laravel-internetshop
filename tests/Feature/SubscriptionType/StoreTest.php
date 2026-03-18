<?php

namespace Tests\Feature\SubscriptionType;

use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_type_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_subscription_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $subscriptionType = SubscriptionType::query()->first();
        $this->assertEquals($data['title'], $subscriptionType->title);
        $this->assertEquals($data['code'], $subscriptionType->code);
    }

    public function test_a_subscription_type_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_subscription_type',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test subscription type',
            'code'  => 'test_subscription_type',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
            'code'  => 'test_subscription_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
            'code'  => 'test_subscription_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_with_empty_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test subscription type',
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_with_invalid_type_of_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test subscription type',
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_subscription_type_with_invalid_value_of_code_cannot_be_stored(): void
    {
        SubscriptionType::query()->create([
            'title' => 'Test subscription type',
            'code'  => 'test_subscription_type',
        ]);
        $data = [
            'title' => 'Test subscription type 2',
            'code'  => 'test_subscription_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }
}
