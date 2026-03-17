<?php

namespace Tests\Feature\Group;

use App\Models\Product;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_group_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($group->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_group_cannot_be_deleted_by_guest(): void
    {
        $group = Group::factory()->create();
        $response = $this->delete($this->getDeleteUri($group->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_group_cannot_be_deleted_by_user(): void
    {
        $group = Group::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($group->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_group_with_relation_to_the_product_cannot_be_deleted(): void
    {
        $group = Group::factory()->create();
        Product::factory()->create(['group_id' => $group->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($group->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_a_group_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_group_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
