<?php

namespace Tag;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Tag\TestCase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/tags/{id}';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_tag_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getUri($tag->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_cannot_be_deleted_by_guest(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->delete($this->getUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_tag_cannot_be_deleted_by_user(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsUser()->delete($this->getUri($tag->id));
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
        $response = $this->actingAsAdmin()->delete($this->getUri($tag->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount('product_tags', 0);
        $this->assertDatabaseCount('products', 2);
    }

    public function test_a_tag_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getUri('test'));
        $response->assertNotFound();
    }

    public function test_a_tag_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getUri(10));
        $response->assertNotFound();
    }
}
