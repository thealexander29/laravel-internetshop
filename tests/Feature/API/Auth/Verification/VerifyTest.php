<?php

namespace API\Auth\Verification;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\API\Auth\Verification\TestCase;

class VerifyTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_auth_verification_can_be_verified_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['email' => 'test_email@test.ru', 'email_verified_at' => null]);
        $hash = sha1($user->getEmailForVerification());
        $params = $this->getVerifyUriParams($user);
        $this->assertEmpty($user->hasVerifiedEmail());
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri($user->id, $hash, $params)
        );
        $response->assertOk();
        $this->assertNotEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_cannot_be_verified_by_guest(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $hash = sha1($user->getEmailForVerification());
        $params = $this->getVerifyUriParams($user);
        $response = $this->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri($user->id, $hash, $params)
        );
        $response->assertUnauthorized();
        $this->assertEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_can_be_verified_by_verified_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['email' => 'test_email@test.ru']);
        $hash = sha1($user->getEmailForVerification());
        $params = $this->getVerifyUriParams($user);
        $this->assertNotEmpty($user->hasVerifiedEmail());
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri($user->id, $hash, $params)
        );
        $response->assertOk();
        $this->assertNotEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_with_invalid_type_of_id_cannot_be_verified(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $hash = sha1($user->getEmailForVerification());
        $params = $this->getVerifyUriParams($user);
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri('test', $hash, $params)
        );
        $response->assertForbidden();
        $this->assertEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_with_invalid_value_of_id_cannot_be_verified(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $hash = sha1($user->getEmailForVerification());
        $params = $this->getVerifyUriParams($user);
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri(10, $hash, $params)
        );
        $response->assertForbidden();
        $this->assertEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_with_invalid_value_of_hash_cannot_be_verified(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $params = $this->getVerifyUriParams($user);
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri($user->id, 'test_hash', $params)
        );
        $response->assertForbidden();
        $this->assertEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_with_empty_params_cannot_be_verified(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $hash = sha1($user->getEmailForVerification());
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri($user->id, $hash)
        );
        $response->assertForbidden();
        $this->assertEmpty($user->hasVerifiedEmail());
    }

    public function test_an_auth_verification_with_invalid_value_of_params_cannot_be_verified(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);
        $anotherUser = User::factory()->create(['email_verified_at' => null]);
        $hash = sha1($user->getEmailForVerification());
        $params = $this->getVerifyUriParams($anotherUser);
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->getJson(
            $this->getVerifyUri($user->id, $hash, $params)
        );
        $response->assertForbidden();
        $this->assertEmpty($user->hasVerifiedEmail());
    }
}
