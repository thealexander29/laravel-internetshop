<?php

namespace Tests\Feature\API\Auth\Password;

use App\Models\User;
use App\Services\BaseService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class EmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_password_can_be_sent_by_guest(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $data = [
            'email' => $user->email,
        ];
        Notification::assertNothingSent();
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getEmailUri(),
            $data
        );
        $response->assertOk();
        Notification::assertSentTo([$user], function (ResetPassword $notification) use ($user) {
            Mail::fake();
            $mail = $notification->toMail($user);
            $baseService = new BaseService();
            $url = "{$baseService->getResetPasswordSiteUrl()}/{$notification->token}?email={$user->email}";
            $this->assertEquals($url, $mail->actionUrl);
            return true;
        });
    }

    public function test_an_auth_password_cannot_be_sent_by_auth_user(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $data = [
            'email' => $user->email,
        ];
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->postJson(
            $this->getEmailUri(),
            $data
        );
        $response->assertRedirect($this->getMainUri());
        Notification::assertNothingSent();
    }

    public function test_an_auth_password_with_empty_data_cannot_be_sent(): void
    {
        Notification::fake();
        User::factory()->create();
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getEmailUri()
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'email',
        ]);
        Notification::assertNothingSent();
    }

    public function test_an_auth_password_with_empty_email_cannot_be_sent(): void
    {
        Notification::fake();
        User::factory()->create();
        $data = [
            'email' => '',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getEmailUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        Notification::assertNothingSent();
    }

    public function test_an_auth_password_with_invalid_type_of_email_cannot_be_sent(): void
    {
        Notification::fake();
        User::factory()->create();
        $data = [
            'email' => 123,
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getEmailUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        Notification::assertNothingSent();
    }

    public function test_an_auth_password_with_invalid_format_of_email_cannot_be_sent(): void
    {
        Notification::fake();
        User::factory()->create();
        $data = [
            'email' => 'test_email',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getEmailUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
        Notification::assertNothingSent();
    }
}
