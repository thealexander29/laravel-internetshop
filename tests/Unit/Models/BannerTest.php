<?php

namespace Tests\Unit\Models;

use App\Http\Filters\BannerFilter;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\Banner\BannerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    private function getProductCacheKey(int $id): string
    {
        return "banner:product:{$id}";
    }

    private function getCategoryCacheKey(int $id): string
    {
        return "banner:category:{$id}";
    }

    public function test_a_banner_is_model(): void
    {
        $banner = Banner::factory()->create();
        $this->assertInstanceOf(Banner::class, $banner);
    }

    public function test_a_banner_can_get_service(): void
    {
        $banner = Banner::factory()->create();
        $bannerService = $banner->getService();
        $this->assertInstanceOf(BannerService::class, $bannerService);
    }

    public function test_a_banner_can_get_empty_service(): void
    {
        $banner = Banner::factory()->create();
        $bannerService = $banner->getEmptyService();
        $this->assertInstanceOf(BannerService::class, $bannerService);
    }

    public function test_a_model_banner_can_get_filter(): void
    {
        $bannerFilter = Banner::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(BannerFilter::class, $bannerFilter);
    }

    public function test_a_model_banner_can_get_types(): void
    {
        $roles = [
            Banner::TYPE_MAIN     => Banner::TYPE_MAIN,
            Banner::TYPE_TILE     => Banner::TYPE_TILE,
            Banner::TYPE_SECTION  => Banner::TYPE_SECTION,
            Banner::TYPE_NEW_ITEM => Banner::TYPE_NEW_ITEM,
            Banner::TYPE_AUTHOR   => Banner::TYPE_AUTHOR,
            Banner::TYPE_CATALOG  => Banner::TYPE_CATALOG,
        ];
        $this->assertEquals($roles, Banner::getTypes());
    }

    public function test_a_model_banner_can_get_default_type(): void
    {
        $this->assertEquals(Banner::TYPE_MAIN, Banner::getDefaultType());
    }

    public function test_a_banner_has_product(): void
    {
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $banner = Banner::factory()->create(['product_id' => $product->id]);
        $this->assertEquals($product, $banner->product);
        $this->assertInstanceOf(Product::class, $banner->product);
    }

    public function test_a_banner_can_get_product(): void
    {
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $banner = Banner::factory()->create(['product_id' => $product->id]);
        $this->assertEquals($product, $banner->getProduct());
        $this->assertInstanceOf(Product::class, $banner->getProduct());
    }

    public function test_a_banner_product_can_be_cached(): void
    {
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $banner = Banner::factory()->create(['product_id' => $product->id]);
        $cacheKey = $this->getProductCacheKey($banner->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $banner->getProduct();
        $this->assertEquals($product, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_banner_has_category(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::find($createdCategory->id);
        $banner = Banner::factory()->create(['category_id' => $category->id]);
        $this->assertEquals($category, $banner->category);
        $this->assertInstanceOf(Category::class, $banner->category);
    }

    public function test_a_banner_can_get_category(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::find($createdCategory->id);
        $banner = Banner::factory()->create(['category_id' => $category->id]);
        $this->assertEquals($category, $banner->getCategory());
        $this->assertInstanceOf(Category::class, $banner->getCategory());
    }

    public function test_a_banner_category_can_be_cached(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::find($createdCategory->id);
        $banner = Banner::factory()->create(['category_id' => $category->id]);
        $cacheKey = $this->getCategoryCacheKey($banner->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $banner->getCategory();
        $this->assertEquals($category, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_banner_can_get_image_url_attribute(): void
    {
        $banner = Banner::factory()->create();
        $this->assertEquals(url("storage/{$banner->image}"), $banner->imageUrl);
    }
}
