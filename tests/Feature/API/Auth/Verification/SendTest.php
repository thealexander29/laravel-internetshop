<?php

namespace API\Auth\Verification;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\API\Auth\Verification\TestCase;

class SendTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_send_can_be_sent_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $user = User::factory()->create(['email' => 'test_email@test.ru', 'email_verified_at' => null]);
        Notification::assertNothingSent();
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getSendUri()
        );
        $response->assertOk();
        Notification::assertSentTo([$user], VerifyEmail::class);
    }

    public function test_an_auth_send_cannot_be_sent_by_guest(): void
    {
        Notification::fake();
        $response = $this->withHeader('Accept', 'application/json')->getJson(
            $this->getSendUri()
        );
        $response->assertUnauthorized();
        Notification::assertNothingSent();
    }

    public function test_an_auth_send_can_be_sent_by_verify_user(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        Notification::assertNothingSent();
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getSendUri()
        );
        $response->assertOk();
        Notification::assertSentTo([$user], VerifyEmail::class);
    }
}
