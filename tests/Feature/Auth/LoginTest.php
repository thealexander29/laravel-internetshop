<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_login_can_be_viewed_by_guest(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get($this->getLoginUri());
        $response->assertOk();
        $response->assertViewIs('auth.login');
        $response->assertSeeHtml('email');
        $response->assertSeeHtml('password');
        $response->assertSeeHtml('remember');
    }

    public function test_an_auth_login_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getLoginUri());
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_login_cannot_be_viewed_by_admin(): void
    {
        $response = $this->actingAsAdmin()->get($this->getLoginUri());
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_login_can_be_submitted_by_guest(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ];
        User::factory()->create($data);
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirect($this->getAdminIndexUri());
    }

    public function test_an_auth_login_cannot_be_submitted_by_user(): void
    {
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ];
        User::factory()->create($data);
        $response = $this->actingAsUser()->post($this->getLoginUri(), $data);
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_login_cannot_be_submitted_by_admin(): void
    {
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ];
        User::factory()->create($data);
        $response = $this->actingAsAdmin()->post($this->getLoginUri(), $data);
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_login_cannot_be_submitted_by_auth_user(): void
    {
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ];
        $user = User::factory()->create(array_merge($data, [
            'role' => 'admin',
        ]));
        $response = $this->actingAs($user)->post($this->getLoginUri(), $data);
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_login_with_empty_data_cannot_be_submitted(): void
    {
        User::factory()->create();
        $response = $this->post($this->getLoginUri());
        $response->assertRedirectBackWithErrors('email', 'password');
        $response->assertInvalid('email');
        $response->assertInvalid('password');
    }

    public function test_an_auth_login_with_empty_email_cannot_be_submitted(): void
    {
        User::factory()->create([
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => '',
            'password' => 'test_password',
        ];
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_an_auth_login_with_invalid_type_of_email_cannot_be_submitted(): void
    {
        User::factory()->create([
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => 123,
            'password' => 'test_password',
        ];
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_an_auth_login_with_invalid_value_of_email_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => 'test_email2@test.ru',
            'password' => 'test_password',
        ];
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_an_auth_login_with_empty_password_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email' => 'test_email@test.ru',
        ]);
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => '',
        ];
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
    }

    public function test_an_auth_login_with_invalid_type_of_password_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email' => 'test_email@test.ru',
        ]);
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 123123123,
        ];
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
    }

    public function test_an_auth_login_with_invalid_value_of_password_cannot_be_submitted(): void
    {
        User::factory()->create([
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $data = [
            'email'    => 'test_email@test.ru',
            'password' => 'test_password2',
        ];
        $response = $this->post($this->getLoginUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_an_auth_logout_can_be_submitted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->post($this->getLogoutUri());
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_logout_can_be_submitted_by_user(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsUser()->post($this->getLogoutUri());
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_auth_logout_cannot_be_submitted_by_guest(): void
    {
        $response = $this->post($this->getLogoutUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
