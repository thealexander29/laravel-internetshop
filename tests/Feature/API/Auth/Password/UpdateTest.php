<?php

namespace Tests\Feature\API\Auth\Password;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_password_can_be_updated_by_guest(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertTrue(Hash::check($data['password'], $updatedUser->password));
    }

    public function test_an_auth_password_cannot_be_updated_by_auth_user(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertRedirect($this->getMainUri());
    }

    public function test_an_auth_password_with_empty_data_cannot_be_updated(): void
    {
        User::factory()->create();
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri()
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'token',
            'email',
            'password',
        ]);
    }

    public function test_an_auth_password_with_empty_token_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $data = [
            'token'                 => '',
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('token');
    }

    public function test_an_auth_password_with_invalid_type_of_token_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $data = [
            'token'                 => 123,
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('token');
    }

    public function test_an_auth_password_with_invalid_value_of_token_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $anotherUser = User::factory()->create(['email' => 'test_another_email@test.ru']);
        $token = Password::createToken($anotherUser);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_password_with_empty_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => '',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_an_auth_password_with_invalid_type_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => 123,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_an_auth_password_with_invalid_value_format_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => 'test_email',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_an_auth_password_with_invalid_value_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => 'test_email2@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_password_with_empty_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => '',
            'password_confirmation' => '',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_password_with_invalid_type_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 123123123,
            'password_confirmation' => 123123123,
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_password_with_invalid_value_length_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'test',
            'password_confirmation' => 'test',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_an_auth_password_with_invalid_value_confirmation_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $token = Password::createToken($user);
        $data = [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test',
        ];
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getUpdateUri(),
            $data
        );
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }
}
