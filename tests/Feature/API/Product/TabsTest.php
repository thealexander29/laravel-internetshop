<?php

namespace Tests\Feature\API\Product;

use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class TabsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_tabs_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(10)->create(['active' => true]);
        $productTabs = [
            'new'  => Product::query()->orderBy('sort')
                                      ->where([['new', true], ['active', true]])
                                      ->limit(10)
                                      ->get(),
            'hit'  => Product::query()->orderBy('sort')
                                      ->where([['hit', true], ['active', true]])
                                      ->limit(10)
                                      ->get(),
            'sale' => Product::query()->orderBy('sort')
                                      ->whereColumn('old_price', '>', 'price')
                                      ->where('active', true)
                                      ->limit(10)
                                      ->get(),
        ];
        $data = [
            'tabs' => ['new', 'hit', 'sale'],
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'new'  => $this->makeJsonIndexProducts($productTabs['new'] ?? []),
            'hit'  => $this->makeJsonIndexProducts($productTabs['hit'] ?? []),
            'sale' => $this->makeJsonIndexProducts($productTabs['sale'] ?? []),
        ]);
    }

    public function test_a_product_tabs_with_empty_products_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'tabs' => ['test_tab'],
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'new'  => [],
            'hit'  => [],
            'sale' => [],
        ]);
    }

    public function test_a_product_tabs_with_empty_data_cannot_be_viewed(): void
    {
        $response = $this->postJson($this->getTabsUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'tabs',
        ]);
    }

    public function test_a_product_tabs_with_tab_value_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product1 = Product::factory()->create(['title' => 'Test product', 'new' => true, 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'new' => true, 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'new' => false, 'active' => true]);
        $this->assertNotEquals($product1->new, $anotherProduct->new);
        $this->assertNotEquals($product2->new, $anotherProduct->new);
        $data = [
            'tabs' => ['new'],
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product1->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_tabs_with_empty_tabs_cannot_be_viewed(): void
    {
        $data = [
            'tabs' => '',
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('tabs');
    }

    public function test_a_product_tabs_with_invalid_type_of_tabs_cannot_be_viewed(): void
    {
        $data = [
            'tabs' => 'test_tabs',
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('tabs');
    }

    public function test_a_product_tabs_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'new' => true, 'sort' => 20, 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'new' => true, 'sort' => 30, 'active' => true]);
        $product3 = Product::factory()->create(['title' => 'Test product 3', 'new' => true, 'sort' => 10, 'active' => true]);
        $data = [
            'tabs' => ['new'],
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertOk();
        $response->assertJson([
            'new' => [
                ['title' => $product3->title],
                ['title' => $product->title],
                ['title' => $product2->title],
            ],
        ]);
    }

    public function test_a_product_tabs_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'new' => true, 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'new' => true, 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'new' => true, 'active' => false]);
        $data = [
            'tabs' => ['new'],
        ];
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_tabs_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(5)->create(['active' => true]);
        $productTabs = [
            'new'  => Product::query()->orderBy('sort')
                ->where([['new', true], ['active', true]])
                ->limit(10)
                ->get(),
            'hit'  => Product::query()->orderBy('sort')
                ->where([['hit', true], ['active', true]])
                ->limit(10)
                ->get(),
            'sale' => Product::query()->orderBy('sort')
                ->whereColumn('old_price', '>', 'price')
                ->where('active', true)
                ->limit(10)
                ->get(),
        ];
        $data = [
            'tabs' => ['new', 'hit', 'sale'],
        ];
        $this->partialMock(ProductService::class, function (MockInterface $mock) use ($productTabs) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadProductTabs')->once()->andReturn($productTabs);
        });
        $keysCacheKey = $this->getKeysCacheKey();
        $tabCacheKey = $this->getTabCacheKey($data);
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($tabCacheKey));
        $response = $this->postJson($this->getTabsUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($keysCacheKey));
        $this->assertEquals($productTabs, Cache::get($tabCacheKey));
        $response2 = $this->postJson($this->getTabsUri(), $data);
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($tabCacheKey));
    }
}
