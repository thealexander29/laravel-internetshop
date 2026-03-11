<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_deleted_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $actingUser = $this->makeSuperAdminUser();
        $user = User::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_deleted_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_deleted_by_user(): void
    {
        $actingUser = $this->makeUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_cannot_be_deleted_by_manager(): void
    {
        $actingUser = $this->makeManagerUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_cannot_be_deleted_by_admin(): void
    {
        $actingUser = $this->makeAdminUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_auth_can_be_deleted_by_manager(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeManagerUser();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAs($user)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_user_with_auth_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeAdminUser();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAs($user)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_user_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsSuperAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsSuperAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
