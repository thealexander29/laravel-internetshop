<?php

namespace Tests\Feature\Category;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_cannot_be_deleted_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_cannot_be_deleted_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_with_relation_to_the_parent_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Category::factory()->create(['parent_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_category_with_relation_to_the_product_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_a_category_with_relation_to_the_banner_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Banner::factory()->create(['category_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('banners', 1);
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
