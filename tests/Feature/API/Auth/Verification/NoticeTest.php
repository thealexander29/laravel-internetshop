<?php

namespace Tests\Feature\API\Auth\Verification;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NoticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_verification_cannot_be_noticed_by_auth_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getNoticeUri());
        $response->assertNotFound();
    }

    public function test_an_auth_verification_cannot_be_noticed_by_guest(): void
    {
        $response = $this->getJson($this->getNoticeUri());
        $response->assertUnauthorized();
    }
}
