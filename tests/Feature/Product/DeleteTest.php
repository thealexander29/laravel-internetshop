<?php

namespace Tests\Feature\Product;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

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

    public function test_a_product_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $dataApi = [];
        $keysCacheKey = $this->getKeysCacheKey();
        $indexCacheKey = $this->getIndexCacheKey($dataApi);
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($keysCacheKey));
        $this->assertTrue(Cache::has($indexCacheKey));
        $product = Product::find(2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_show_by_id_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $dataApi = [
            'cart'        => [
                ['id' => $product->id, 'qty' => 1],
            ],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $showByIdCacheKey = $this->getShowByIdCacheKey($product->id);
        $this->assertFalse(Cache::has($showByIdCacheKey));
        $responseApi = $this->postJson($this->getApiCartIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByIdCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByIdCacheKey));
    }

    public function test_a_product_show_by_sku_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => true]);
        $showByCodeCacheKey = $this->getShowBySkuCacheKey($product->sku);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($product->sku));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_product_prices_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $pricesCacheKey = $this->getPricesCacheKey();
        $this->assertFalse(Cache::has($pricesCacheKey));
        $responseApi = $this->postJson($this->getApiFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($pricesCacheKey));
        $product = Product::find(2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($pricesCacheKey));
    }

    public function test_a_product_tabs_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $dataApi = [
            'tabs' => ['new'],
        ];
        $keysCacheKey = $this->getKeysCacheKey();
        $tabCacheKey = $this->getTabCacheKey($dataApi);
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($tabCacheKey));
        $responseApi = $this->postJson($this->getApiTabsUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($keysCacheKey));
        $this->assertTrue(Cache::has($tabCacheKey));
        $product = Product::find(2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($tabCacheKey));
    }

    public function test_a_product_relation_to_the_category_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->create(['category_id' => $anotherCategory->id]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);
        $category->getActiveProducts();
        $anotherCategory->getActiveProducts();
        $categoryProductsBeforeCacheKey = $this->getCategoryProductsCacheKey($category->id);
        $anotherCategoryProductsCacheKey = $this->getCategoryProductsCacheKey($anotherCategory->id);
        $this->assertTrue(Cache::has($categoryProductsBeforeCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($categoryProductsBeforeCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
    }

    public function test_a_product_relation_to_the_group_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $anotherGroup = Group::factory()->create();
        Product::factory()->create(['group_id' => $group->id]);
        Product::factory()->create(['group_id' => $anotherGroup->id]);
        $product = Product::factory()->create([
            'group_id' => $group->id,
        ]);
        $group->getActiveProducts();
        $anotherGroup->getActiveProducts();
        $groupProductsBeforeCacheKey = $this->getGroupProductsCacheKey($group->id);
        $anotherGroupProductsCacheKey = $this->getGroupProductsCacheKey($anotherGroup->id);
        $this->assertTrue(Cache::has($groupProductsBeforeCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($groupProductsBeforeCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
    }

    public function test_a_product_relation_to_the_product_review_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $productReview = ProductReview::factory()->create(['product_id' => $product->id]);
        $anotherProductReview = ProductReview::factory()->create(['product_id' => $anotherProduct->id]);
        $productReview->getProduct();
        $anotherProductReview->getProduct();
        $productReviewProductCacheKey = $this->getProductReviewProductCacheKey(
            $productReview->product_id,
            $productReview->user_id
        );
        $anotherProductReviewProductCacheKey = $this->getProductReviewProductCacheKey(
            $anotherProductReview->product_id,
            $anotherProductReview->user_id
        );
        $this->assertTrue(Cache::has($productReviewProductCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewProductCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($productReviewProductCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewProductCacheKey));
    }
}
