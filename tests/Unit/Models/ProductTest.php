<?php

namespace Tests\Unit\Models;

use App\Http\Filters\ProductFilter;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\Tag;
use App\Models\User;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private function getCategoryCacheKey(int $id): string
    {
        return "product:category:{$id}";
    }

    private function getTagsCacheKey(int $id): string
    {
        return "product:tags:{$id}";
    }

    private function getColorsCacheKey(int $id): string
    {
        return "product:colors:{$id}";
    }

    private function getGroupCacheKey(int $id): string
    {
        return "product:group:{$id}";
    }

    private function getImagesCacheKey(int $id): string
    {
        return "product:images:{$id}";
    }

    private function getReviewsCacheKey(int $id): string
    {
        return "product:reviews:{$id}";
    }

    public function test_a_product_is_model(): void
    {
        $product = Product::factory()->create();
        $this->assertInstanceOf(Product::class, $product);
    }

    public function test_a_product_can_get_service(): void
    {
        $product = Product::factory()->create();
        $productService = $product->getService();
        $this->assertInstanceOf(ProductService::class, $productService);
    }

    public function test_a_product_can_get_empty_service(): void
    {
        $product = Product::factory()->create();
        $productService = $product->getEmptyService();
        $this->assertInstanceOf(ProductService::class, $productService);
    }

    public function test_a_model_product_can_get_filter(): void
    {
        $productFilter = Product::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(ProductFilter::class, $productFilter);
    }

    public function test_a_product_has_category(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::find($createdCategory->id);
        $product = Product::factory()->create(['category_id' => $category->id]);
        $this->assertEquals($category, $product->category);
        $this->assertInstanceOf(Category::class, $product->category);
    }

    public function test_a_product_can_get_category(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::find($createdCategory->id);
        $product = Product::factory()->create(['category_id' => $category->id]);
        $this->assertEquals($category, $product->getCategory());
        $this->assertInstanceOf(Category::class, $product->getCategory());
    }

    public function test_a_product_category_can_be_cached(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::find($createdCategory->id);
        $product = Product::factory()->create(['category_id' => $category->id]);
        $cacheKey = $this->getCategoryCacheKey($product->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $product->getCategory();
        $this->assertEquals($category, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_has_tags(): void
    {
        $product = Product::factory()->create();
        Tag::factory(2)->create();
        $tags = Tag::all();
        $tagIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagIds);
        $this->assertEquals($tagIds, $product->tags->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $product->tags);
    }

    public function test_a_product_can_get_tags(): void
    {
        $product = Product::factory()->create();
        Tag::factory(2)->create();
        $tags = Tag::all();
        $tagIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagIds);
        $this->assertEquals($tagIds, $product->getTags()->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $product->getTags());
    }

    public function test_a_product_tags_can_be_cached(): void
    {
        $product = Product::factory()->create();
        Tag::factory(2)->create();
        $tags = Tag::all();
        $tagIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagIds);
        $cacheKey = $this->getTagsCacheKey($product->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $product->getTags();
        $this->assertEquals($tagIds, Cache::get($cacheKey)->pluck('id')->toArray());
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_can_get_tag_ids(): void
    {
        $product = Product::factory()->create();
        Tag::factory(2)->create();
        $tags = Tag::all();
        $tagIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagIds);
        $this->assertEquals($tagIds, $product->getTagIds());
    }

    public function test_a_product_has_colors(): void
    {
        $product = Product::factory()->create();
        Color::factory(2)->create();
        $colors = Color::all();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        $this->assertEquals($colorIds, $product->colors->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $product->colors);
    }

    public function test_a_product_can_get_colors(): void
    {
        $product = Product::factory()->create();
        Color::factory(2)->create();
        $colors = Color::all();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        $this->assertEquals($colorIds, $product->getColors()->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $product->getColors());
    }

    public function test_a_product_colors_can_be_cached(): void
    {
        $product = Product::factory()->create();
        Color::factory(2)->create();
        $colors = Color::all();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        $cacheKey = $this->getColorsCacheKey($product->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $product->getColors();
        $this->assertEquals($colorIds, Cache::get($cacheKey)->pluck('id')->toArray());
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_can_get_color_ids(): void
    {
        $product = Product::factory()->create();
        Color::factory(2)->create();
        $colors = Color::all();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        $this->assertEquals($colorIds, $product->getColorIds());
    }

    public function test_a_product_has_group(): void
    {
        $createdGroup = Group::factory()->create();
        $group = Group::find($createdGroup->id);
        $product = Product::factory()->create(['group_id' => $group->id]);
        $this->assertEquals($group, $product->group);
        $this->assertInstanceOf(Group::class, $product->group);
    }

    public function test_a_product_can_get_group(): void
    {
        $createdGroup = Group::factory()->create();
        $group = Group::find($createdGroup->id);
        $product = Product::factory()->create(['group_id' => $group->id]);
        $this->assertEquals($group, $product->getGroup());
        $this->assertInstanceOf(Group::class, $product->getGroup());
    }

    public function test_a_product_group_can_be_cached(): void
    {
        $createdGroup = Group::factory()->create();
        $group = Group::find($createdGroup->id);
        $product = Product::factory()->create(['group_id' => $group->id]);
        $cacheKey = $this->getGroupCacheKey($product->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $product->getGroup();
        $this->assertEquals($group, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_has_images(): void
    {
        $product = Product::factory()->create();
        ProductImage::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $productImages = ProductImage::query()->where('product_id', $product->id)->get();
        $this->assertEquals($productImages, $product->productImages);
        $this->assertInstanceOf(Collection::class, $product->productImages);
    }

    public function test_a_product_can_get_images(): void
    {
        $product = Product::factory()->create();
        ProductImage::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $productImages = ProductImage::query()->where('product_id', $product->id)->get();
        $this->assertEquals($productImages, $product->getProductImages());
        $this->assertInstanceOf(Collection::class, $product->getProductImages());
    }

    public function test_a_product_images_can_be_cached(): void
    {
        $product = Product::factory()->create();
        ProductImage::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $productImages = ProductImage::query()->where('product_id', $product->id)->get();
        $cacheKey = $this->getImagesCacheKey($product->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $product->getProductImages();
        $this->assertEquals($productImages, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_has_reviews(): void
    {
        User::factory()->create();
        $product = Product::factory()->create();
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $productReviews = ProductReview::query()->where('product_id', $product->id)->get();
        $this->assertEquals($productReviews, $product->productReviews);
        $this->assertInstanceOf(Collection::class, $product->productReviews);
    }

    public function test_a_product_has_active_reviews(): void
    {
        User::factory()->create();
        $product = Product::factory()->create();
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
            'active'     => true,
        ]);
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
            'active'     => false,
        ]);
        $activeProductReviews = ProductReview::query()->where([
            ['product_id', $product->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeProductReviews, $product->activeProductReviews);
        $this->assertInstanceOf(Collection::class, $product->activeProductReviews);
    }

    public function test_a_product_can_get_active_reviews(): void
    {
        User::factory()->create();
        $product = Product::factory()->create();
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
            'active'     => true,
        ]);
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
            'active'     => false,
        ]);
        $activeProductReviews = ProductReview::query()->where([
            ['product_id', $product->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeProductReviews, $product->getActiveProductReviews());
        $this->assertInstanceOf(Collection::class, $product->getActiveProductReviews());
    }

    public function test_a_active_product_reviews_can_be_cached(): void
    {
        User::factory()->create();
        $product = Product::factory()->create();
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
            'active'     => true,
        ]);
        ProductReview::factory(2)->create([
            'product_id' => $product->id,
            'active'     => false,
        ]);
        $activeProductReviews = ProductReview::query()->where([
            ['product_id', $product->id],
            ['active', true],
        ])->get();
        $cacheKey = $this->getReviewsCacheKey($product->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $product->getActiveProductReviews();
        $this->assertEquals($activeProductReviews, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_has_banners(): void
    {
        $product = Product::factory()->create();
        Banner::factory(2)->create(['product_id' => $product->id]);
        $banners = Banner::query()->where('product_id', $product->id)->get();
        $this->assertEquals($banners, $product->banners);
        $this->assertInstanceOf(Collection::class, $product->banners);
    }

    public function test_a_product_can_get_image_url_attribute(): void
    {
        $product = Product::factory()->create();
        $product2 = Product::factory()->create([
            'preview_image' => null,
        ]);
        $this->assertEquals(url("storage/{$product->preview_image}"), $product->imageUrl);
        $this->assertEquals(url('assets/images/no_image.jpg'), $product2->imageUrl);
    }

    public function test_a_product_can_get_average_rating(): void
    {
        User::factory()->create();
        $product = Product::factory()->create();
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $productReview2 = ProductReview::factory()->create([
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $averageRating = ($productReview->rating + $productReview2->rating) / 2;
        $this->assertEquals($averageRating, $product->getAverageRating());
    }

    public function test_a_product_can_get_new_title_attribute(): void
    {
        $product = Product::factory()->create(['new' => true]);
        $product2 = Product::factory()->create(['new' => false]);
        $this->assertEquals(Product::YES_TITLE, $product->newTitle);
        $this->assertEquals(Product::NO_TITLE, $product2->newTitle);
    }

    public function test_a_product_can_get_hit_title_attribute(): void
    {
        $product = Product::factory()->create(['hit' => true]);
        $product2 = Product::factory()->create(['hit' => false]);
        $this->assertEquals(Product::YES_TITLE, $product->hitTitle);
        $this->assertEquals(Product::NO_TITLE, $product2->hitTitle);
    }

    public function test_a_product_can_get_print_price_attribute(): void
    {
        $product = Product::factory()->create(['price' => 100]);
        $this->assertEquals('$100', $product->printPrice);
    }

    public function test_a_product_can_get_print_old_price_attribute(): void
    {
        $product = Product::factory()->create(['old_price' => 120]);
        $this->assertEquals('$120', $product->printOldPrice);
    }

    public function test_a_product_can_get_sale_attribute(): void
    {
        $product = Product::factory()->create(['price' => 80, 'old_price' => 100]);
        $product2 = Product::factory()->create(['price' => 100, 'old_price' => null]);
        $product3 = Product::factory()->create(['price' => 100, 'old_price' => 80]);
        $this->assertEquals(20, $product->sale);
        $this->assertEquals(0, $product2->sale);
        $this->assertEquals(0, $product3->sale);
    }

    public function test_a_product_can_get_print_sale_attribute(): void
    {
        $product = Product::factory()->create(['price' => 80, 'old_price' => 100]);
        $this->assertEquals('-20%', $product->printSale);
    }

    public function test_a_product_can_get_show_url_attribute(): void
    {
        $product = Product::factory()->create();
        $this->assertEquals(config('app.url') . "/product/{$product->sku}", $product->showUrl);
    }
}
