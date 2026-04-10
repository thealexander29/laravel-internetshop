<?php

namespace Tests\Unit\Models;

use App\Http\Filters\CategoryFilter;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\Category\CategoryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function getProductsCacheKey(int $id): string
    {
        return "category:products:{$id}";
    }

    public function test_a_category_is_model(): void
    {
        $category = Category::factory()->create();
        $this->assertInstanceOf(Category::class, $category);
    }

    public function test_a_category_can_get_service(): void
    {
        $category = Category::factory()->create();
        $categoryService = $category->getService();
        $this->assertInstanceOf(CategoryService::class, $categoryService);
    }

    public function test_a_category_can_get_empty_service(): void
    {
        $category = Category::factory()->create();
        $categoryService = $category->getEmptyService();
        $this->assertInstanceOf(CategoryService::class, $categoryService);
    }

    public function test_a_model_category_can_get_filter(): void
    {
        $categoryFilter = Category::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(CategoryFilter::class, $categoryFilter);
    }

    public function test_a_category_has_products(): void
    {
        $category = Category::factory()->create();
        Product::factory(2)->create(['category_id' => $category->id]);
        $products = Product::query()->where('category_id', $category->id)->get();
        $this->assertEquals($products, $category->products);
        $this->assertInstanceOf(Collection::class, $category->products);
    }

    public function test_a_category_has_active_products(): void
    {
        $category = Category::factory()->create();
        Product::factory(2)->create(['category_id' => $category->id, 'active' => true]);
        Product::factory(2)->create(['category_id' => $category->id, 'active' => false]);
        $activeProducts = Product::query()->where([
            ['category_id', $category->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeProducts, $category->activeProducts);
        $this->assertInstanceOf(Collection::class, $category->activeProducts);
    }

    public function test_a_category_can_get_active_products(): void
    {
        $category = Category::factory()->create();
        Product::factory(2)->create(['category_id' => $category->id, 'active' => true]);
        Product::factory(2)->create(['category_id' => $category->id, 'active' => false]);
        $activeProducts = Product::query()->where([
            ['category_id', $category->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeProducts, $category->getActiveProducts());
        $this->assertInstanceOf(Collection::class, $category->getActiveProducts());
    }

    public function test_a_category_active_products_can_be_cached(): void
    {
        $category = Category::factory()->create();
        Product::factory(2)->create(['category_id' => $category->id, 'active' => true]);
        Product::factory(2)->create(['category_id' => $category->id, 'active' => false]);
        $activeProducts = Product::query()->where([
            ['category_id', $category->id],
            ['active', true],
        ])->get();
        $cacheKey = $this->getProductsCacheKey($category->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $category->getActiveProducts();
        $this->assertEquals($activeProducts, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_category_can_get_all_active_products(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $childCategory = Category::factory()->create(['parent_id' => $category->id, 'active' => true]);
        Product::factory(2)->create(['category_id' => $category->id, 'active' => true]);
        Product::factory(2)->create(['category_id' => $childCategory->id, 'active' => true]);
        $allActiveProducts = Product::query()->where([
            ['active', true],
        ])->get();
        $this->assertEquals($allActiveProducts, $category->getAllActiveProducts());
        $this->assertInstanceOf(Collection::class, $category->getActiveProducts());
    }

    public function test_a_category_can_get_image_url_attribute(): void
    {
        $category = Category::factory()->create();
        $category2 = Category::factory()->create([
            'parent_id'     => null,
            'preview_image' => null,
        ]);
        $this->assertEquals(url("storage/{$category->preview_image}"), $category->imageUrl);
        $this->assertEquals(url('assets/images/no_image.jpg'), $category2->imageUrl);
    }

    public function test_a_category_can_get_background_image_url_attribute(): void
    {
        $category = Category::factory()->create();
        $childCategory = Category::factory()->create([
            'parent_id'        => $category->id,
            'background_image' => null,
        ]);
        $category2 = Category::factory()->create([
            'parent_id'        => null,
            'background_image' => null,
        ]);
        $this->assertEquals(url("storage/{$category->background_image}"), $category->backgroundImageUrl);
        $this->assertEquals(url("storage/{$category->background_image}"), $childCategory->backgroundImageUrl);
        $this->assertEquals(url('assets/images/no_background_image.png'), $category2->backgroundImageUrl);
    }

    public function test_a_category_has_banners(): void
    {
        $category = Category::factory()->create();
        Banner::factory(2)->create(['category_id' => $category->id]);
        $banners = Banner::query()->where('category_id', $category->id)->get();
        $this->assertEquals($banners, $category->banners);
        $this->assertInstanceOf(Collection::class, $category->banners);
    }
}
