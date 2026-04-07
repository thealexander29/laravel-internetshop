<?php

namespace Tests\Feature\API\Auth\Password;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_password_cannot_be_reset_by_guest(): void
    {
        $token = 'test_token';
        $response = $this->withHeader('Accept', 'application/json')->getJson(
            $this->getResetUri($token)
        );
        $response->assertMethodNotAllowed();
    }

    public function test_an_auth_password_cannot_be_reset_by_auth_user(): void
    {
        $user = User::factory()->create();
        $token = 'test_token';
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getResetUri($token)
        );
        $response->assertRedirect($this->getMainUri());
    }
}
