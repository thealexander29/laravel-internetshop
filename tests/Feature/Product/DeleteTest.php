<?php

namespace Product;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Product\TestCase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/products/{id}';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_product_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $response = $this->actingAsAdmin()->delete($this->getUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_cannot_be_deleted_by_guest(): void
    {
        $product = Product::factory()->create();
        $response = $this->delete($this->getUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_cannot_be_deleted_by_user(): void
    {
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->delete($this->getUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getUri(10));
        $response->assertNotFound();
    }
}
