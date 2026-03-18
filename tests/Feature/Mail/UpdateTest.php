<?php

namespace Tests\Feature\Mail;

use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirect($this->getShowUri($mail->id));
        $updatedMail = Mail::query()->find($mail->id);
        $this->assertEquals($mail->id, $updatedMail->id);
        $this->assertEquals($data['title'], $updatedMail->title);
        $this->assertEquals($data['content'], $updatedMail->content);
        $this->assertEquals($data['subscription_type_id'], $updatedMail->subscription_type_id);
    }

    public function test_a_mail_cannot_be_updated_by_guest(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_cannot_be_updated_by_user(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => date('Y-m-d H:i:s'),
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirect($this->getShowUri($mail->id));
        $updatedMail = Mail::query()->find($mail->id);
        $this->assertEquals($mail->id, $updatedMail->id);
        $this->assertEquals($data['title'], $updatedMail->title);
        $this->assertEquals($data['content'], $updatedMail->content);
        $this->assertEquals($data['subscription_type_id'], $updatedMail->subscription_type_id);
        $this->assertEquals($data['send_at'], $updatedMail->send_at);
    }

    public function test_a_mail_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create([
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => date('Y-m-d H:i:s'),
            'sent_at'              => null,
        ]);
        $this->assertNotEmpty($mail->send_at);
        $data = [
            'title'                => $mail->title,
            'content'              => $mail->content,
            'subscription_type_id' => $mail->subscription_type_id,
            'send_at'              => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirect($this->getShowUri($mail->id));
        $updatedMail = Mail::query()->find($mail->id);
        $this->assertEquals($mail->id, $updatedMail->id);
        $this->assertEmpty($updatedMail->send_at);
    }

    public function test_a_mail_with_empty_data_cannot_be_updated(): void
    {
        $mail = Mail::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id));
        $response->assertRedirectBackWithErrors(['title', 'content', 'subscription_type_id']);
        $response->assertInvalid('title');
        $response->assertInvalid('content');
        $response->assertInvalid('subscription_type_id');
    }

    public function test_a_mail_with_empty_title_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => '',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_mail_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 123,
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_mail_with_empty_content_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => '',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
    }

    public function test_a_mail_with_invalid_type_of_content_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 123,
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
    }

    public function test_a_mail_with_empty_subscription_type_id_cannot_be_updated(): void
    {
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('subscription_type_id');
        $response->assertInvalid('subscription_type_id');
    }

    public function test_a_mail_with_invalid_type_of_subscription_type_id_cannot_be_updated(): void
    {
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => 'test_subscription_type_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('subscription_type_id');
        $response->assertInvalid('subscription_type_id');
    }

    public function test_a_mail_with_invalid_value_of_subscription_type_id_cannot_be_updated(): void
    {
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('subscription_type_id');
        $response->assertInvalid('subscription_type_id');
    }

    public function test_a_mail_with_invalid_type_of_send_at_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => null]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => 'test_send_at',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('send_at');
        $response->assertInvalid('send_at');
    }

    public function test_a_mail_with_not_available_value_of_sent_at_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create(['sent_at' => date('Y-m-d H:i:s')]);
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($mail->id), $data);
        $response->assertRedirectBackWithErrors('send_at');
        $response->assertInvalid('send_at');
    }

    public function test_a_mail_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_mail_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $data = [
            'title'                => 'Test mail',
            'content'              => 'Test mail content',
            'subscription_type_id' => $subscriptionType->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
