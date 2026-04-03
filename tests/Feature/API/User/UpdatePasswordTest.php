<?php

namespace Tests\Feature\API\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_password_can_be_updated_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
            'old_password'          => 'password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertTrue(Hash::check($data['password'], $updatedUser->password));
    }

    public function test_a_user_password_cannot_be_updated_by_guest(): void
    {
        User::factory()->create();
        $data = [
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
            'old_password'          => 'password',
        ];
        $response = $this->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnauthorized();
    }

    public function test_a_user_password_cannot_be_updated_by_not_verified_user(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $data = [
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
            'old_password'          => 'password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertForbidden();
    }

    public function test_a_user_password_with_empty_data_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'password',
            'old_password',
        ]);
    }

    public function test_a_user_password_with_empty_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => '',
            'password_confirmation' => 'test_password',
            'old_password'          => 'password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_a_user_password_with_invalid_type_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => 123123123,
            'password_confirmation' => 123123123,
            'old_password'          => 'password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_a_user_password_with_invalid_value_length_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => 'test',
            'password_confirmation' => 'test',
            'old_password'          => 'password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_a_user_password_with_invalid_value_confirmation_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => 'test_password',
            'password_confirmation' => 'test',
            'old_password'          => 'password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('password');
    }

    public function test_a_user_password_with_invalid_type_of_old_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
            'old_password'          => 123123123,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('old_password');
    }

    public function test_a_user_password_with_invalid_value_of_old_password_cannot_be_updated(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $data = [
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
            'old_password'          => 'another_password',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdatePasswordUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('old_password');
    }
}
