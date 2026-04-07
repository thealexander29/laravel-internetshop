<?php

namespace Tests\Feature\API\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_logout_can_be_submitted_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->postJson(
            $this->getLogoutUri()
        );
        $response->assertOk();
    }

    public function test_an_auth_logout_cannot_be_submitted_by_guest(): void
    {
        $response = $this->withHeader('Accept', 'application/json')->postJson(
            $this->getLogoutUri()
        );
        $response->assertUnauthorized();
    }
}
