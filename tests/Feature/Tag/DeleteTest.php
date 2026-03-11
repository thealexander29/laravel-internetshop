<?php

namespace Tests\Feature\Tag;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($tag->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_cannot_be_deleted_by_guest(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->delete($this->getDeleteUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_tag_cannot_be_deleted_by_user(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_tag_with_relation_to_the_product_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $products = Product::factory(2)->create();
        $productIds = $products->pluck('id')->toArray();
        $tag->products()->attach($productIds);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('product_tags', 2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($tag->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount('product_tags', 0);
        $this->assertDatabaseCount('products', 2);
    }

    public function test_a_tag_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_tag_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
