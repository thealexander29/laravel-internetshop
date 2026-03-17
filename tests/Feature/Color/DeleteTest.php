<?php

namespace Tests\Feature\Color;

use App\Models\Color;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($color->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_cannot_be_deleted_by_guest(): void
    {
        $color = Color::factory()->create();
        $response = $this->delete($this->getDeleteUri($color->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_color_cannot_be_deleted_by_user(): void
    {
        $color = Color::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($color->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_color_with_relation_to_the_product_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create();
        $products = Product::factory(2)->create();
        $productIds = $products->pluck('id')->toArray();
        $color->products()->attach($productIds);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('color_products', 2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($color->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount('color_products', 0);
        $this->assertDatabaseCount('products', 2);
    }

    public function test_a_color_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_color_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
