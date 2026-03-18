<?php

namespace Tests\Feature\Mail;

use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $mail = Mail::query()->first();
        $this->assertEquals($data['title'], $mail->title);
        $this->assertEquals($data['content'], $mail->content);
        $this->assertEquals($data['subscription_type_id'], $mail->subscription_type_id);
    }

    public function test_a_mail_cannot_be_stored_by_guest(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_cannot_be_stored_by_user(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => date('Y-m-d H:i:s'),
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $mail = Mail::query()->find(1);
        $this->assertEquals($data['title'], $mail->title);
        $this->assertEquals($data['content'], $mail->content);
        $this->assertEquals($data['subscription_type_id'], $mail->subscription_type_id);
        $this->assertEquals($data['send_at'], $mail->send_at);
    }

    public function test_a_mail_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'content', 'subscription_type_id']);
        $response->assertInvalid('title');
        $response->assertInvalid('content');
        $response->assertInvalid('subscription_type_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_empty_title_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => '',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 123,
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_empty_content_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => '',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_invalid_type_of_content_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 123,
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_empty_subscription_type_id_cannot_be_stored(): void
    {
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('subscription_type_id');
        $response->assertInvalid('subscription_type_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_invalid_type_of_subscription_type_id_cannot_be_stored(): void
    {
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => 'test_subscription_type_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('subscription_type_id');
        $response->assertInvalid('subscription_type_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_invalid_value_of_subscription_type_id_cannot_be_stored(): void
    {
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('subscription_type_id');
        $response->assertInvalid('subscription_type_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_mail_with_invalid_type_of_send_at_cannot_be_stored(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => 'test_send_at',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('send_at');
        $response->assertInvalid('send_at');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }
}
