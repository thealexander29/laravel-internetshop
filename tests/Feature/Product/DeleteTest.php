<?php

namespace Tests\Feature\Product;

use App\Models\Banner;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_cannot_be_deleted_by_guest(): void
    {
        $product = Product::factory()->create();
        $response = $this->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_cannot_be_deleted_by_user(): void
    {
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_with_relation_to_the_tag_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $tags = Tag::factory(2)->create();
        $tagIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagIds);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('product_tags', 2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount('product_tags', 0);
        $this->assertDatabaseCount('tags', 2);
    }

    public function test_a_product_with_relation_to_the_color_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $colors = Color::factory(2)->create();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('color_products', 2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount('color_products', 0);
        $this->assertDatabaseCount('colors', 2);
    }

    public function test_a_product_with_relation_to_the_banner_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();
        Banner::factory()->create(['product_id' => $product->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('banners', 1);
    }

    public function test_a_product_with_relation_to_the_product_review_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        User::factory()->create();
        ProductReview::factory()->create(['product_id' => $product->id]);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('product_reviews', 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_a_product_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
