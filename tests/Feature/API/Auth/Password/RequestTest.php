<?php

namespace Tests\Feature\API\Auth\Password;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_password_cannot_be_requested_by_guest(): void
    {
        $response = $this->getJson($this->getRequestUri());
        $response->assertMethodNotAllowed();
    }

    public function test_an_auth_password_cannot_be_requested_by_auth_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getRequestUri());
        $response->assertRedirect($this->getMainUri());
    }
}
