<?php

namespace Category;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Category\TestCase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/categories/{id}';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_category_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $response = $this->actingAsAdmin()->delete($this->getUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_cannot_be_deleted_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->delete($this->getUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_cannot_be_deleted_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->delete($this->getUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getUri(10));
        $response->assertNotFound();
    }
}
