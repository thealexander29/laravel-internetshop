<?php

namespace Tests\Feature\API\Product;

use App\Models\Color;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class FilterListTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_filter_list_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        $categories = Category::query()
            ->orderBy('sort')
            ->whereNull('parent_id')
            ->where('active', true)
            ->get();
        Tag::factory(3)->create();
        Color::factory(3)->create();
        $productWithMinPrice = Product::factory()->create(['price' => 100, 'active' => true]);
        Product::factory()->create(['price' => 200, 'active' => true]);
        $productWithMaxPrice = Product::factory()->create(['price' => 300, 'active' => true]);
        $response = $this->postJson($this->getFilterListUri());
        $response->assertOk();
        $response->assertExactJson([
            'categories' => $this->makeJsonCategories($categories),
            'colors'     => $this->makeJsonColors(Color::all()),
            'tags'       => $this->makeJsonTags(Tag::all()),
            'price'      => [
                'max' => $productWithMaxPrice->price,
                'min' => $productWithMinPrice->price,
            ],
        ]);
    }

    public function test_a_product_filter_list_with_empty_filter_list_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->postJson($this->getFilterListUri());
        $response->assertOk();
        $response->assertExactJson([
            'categories' => [],
            'colors'     => [],
            'tags'       => [],
            'price'      => [
                'max' => 99999,
                'min' => 0,
            ],
        ]);
    }

    public function test_a_product_filter_list_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['parent_id' => null, 'active' => true]);
        $anotherCategory = Category::factory()->create(['parent_id' => null, 'active' => true]);
        $childCategory = Category::factory()->create(['parent_id' => $category->id, 'active' => true]);
        $product = Product::factory()->create(['category_id' => $category->id, 'active' => true]);
        $product2 = Product::factory()->create(['category_id' => $childCategory->id, 'active' => true]);
        Product::factory()->create(['category_id' => $anotherCategory->id, 'active' => true]);
        $tag = Tag::factory()->create();
        $tag2 = Tag::factory()->create();
        Tag::factory()->create();
        $color = Color::factory()->create();
        $color2 = Color::factory()->create();
        Color::factory()->create();
        $product->tags()->attach([$tag->id]);
        $product2->tags()->attach([$tag2->id]);
        $product->colors()->attach([$color->id]);
        $product2->colors()->attach([$color2->id]);
        $prices = [
            $product->id => $product->price,
            $product2->id => $product2->price,
        ];
        $data = [
            'category_id' => $category->id,
        ];
        $response = $this->postJson($this->getFilterListUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'categories' => $this->makeJsonCategories($category->getActiveChildren()),
            'colors'     => $this->makeJsonColors($product->getColors()->merge($product2->getColors())),
            'tags'       => $this->makeJsonTags($product->getTags()->merge($product2->getTags())),
            'price'      => [
                'max' => max($prices),
                'min' => min($prices),
            ],
        ]);
    }

    public function test_a_product_filter_list_with_empty_category_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['parent_id' => null, 'active' => true]);
        $data = [
            'category_id' => $category->id,
        ];
        $response = $this->postJson($this->getFilterListUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'categories' => [],
            'colors'     => [],
            'tags'       => [],
            'price'      => [
                'max' => 99999,
                'min' => 0,
            ],
        ]);
    }

    public function test_a_product_filter_list_with_invalid_type_of_category_cannot_be_viewed(): void
    {
        $data = [
            'category_id' => 'test',
        ];
        $response = $this->postJson($this->getFilterListUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('category_id');
    }

    public function test_a_product_filter_list_with_invalid_value_of_category_cannot_be_viewed(): void
    {
        $data = [
            'category_id' => 10,
        ];
        $response = $this->postJson($this->getFilterListUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('category_id');
    }

    public function test_a_product_filter_list_with_not_available_category_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['parent_id' => null, 'active' => false]);
        $data = [
            'category_id' => $category->id,
        ];
        $response = $this->postJson($this->getFilterListUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'categories' => [],
            'colors'     => [],
            'tags'       => [],
            'price'      => [
                'max' => 99999,
                'min' => 0,
            ],
        ]);
    }

    public function test_a_product_filter_list_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::query()
            ->orderBy('sort')
            ->whereNull('parent_id')
            ->where('active', true)
            ->get();
        Tag::factory(3)->create();
        Color::factory(3)->create();
        Product::factory()->create(['price' => 100, 'active' => true]);
        Product::factory()->create(['price' => 200, 'active' => true]);
        Product::factory()->create(['price' => 300, 'active' => true]);
        $categoryIndexCacheKey = $this->getCategoryIndexCacheKey();
        $tagIndexCacheKey = $this->getTagIndexCacheKey();
        $colorIndexCacheKey = $this->getColorIndexCacheKey();
        $pricesCacheKey = $this->getPricesCacheKey();
        $this->assertEmpty(Cache::get($categoryIndexCacheKey));
        $this->assertEmpty(Cache::get($tagIndexCacheKey));
        $this->assertEmpty(Cache::get($colorIndexCacheKey));
        $this->assertEmpty(Cache::get($pricesCacheKey));
        $response = $this->postJson($this->getFilterListUri());
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($categoryIndexCacheKey));
        $this->assertNotEmpty(Cache::get($tagIndexCacheKey));
        $this->assertNotEmpty(Cache::get($colorIndexCacheKey));
        $this->assertNotEmpty(Cache::get($pricesCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($categoryIndexCacheKey));
        $this->assertEmpty(Cache::get($tagIndexCacheKey));
        $this->assertEmpty(Cache::get($colorIndexCacheKey));
        $this->assertEmpty(Cache::get($pricesCacheKey));
    }

    public function test_a_product_filter_list_with_full_data_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $createdCategory = Category::factory()->create(['parent_id' => null, 'active' => true]);
        $category = Category::find($createdCategory->id);
        $anotherCategory = Category::factory()->create(['parent_id' => null, 'active' => true]);
        $childCategory = Category::factory()->create(['parent_id' => $category->id, 'active' => true]);
        $product = Product::factory()->create(['category_id' => $category->id, 'active' => true]);
        $product2 = Product::factory()->create(['category_id' => $childCategory->id, 'active' => true]);
        $anotherProduct = Product::factory()->create(['category_id' => $anotherCategory->id, 'active' => true]);
        $tag = Tag::factory()->create();
        $tag2 = Tag::factory()->create();
        Tag::factory()->create();
        $color = Color::factory()->create();
        $color2 = Color::factory()->create();
        Color::factory()->create();
        $product->tags()->attach([$tag->id]);
        $product2->tags()->attach([$tag2->id]);
        $product->colors()->attach([$color->id]);
        $product2->colors()->attach([$color2->id]);
        $data = [
            'category_id' => $category->id,
        ];
        $categoryShowByIdCacheKey = $this->getCategoryShowByIdCacheKey($category->id);
        $categoryProductsCacheKey = $this->getCategoryProductsCacheKey($category->id);
        $categoryChildrenCacheKey = $this->getCategoryChildrenCacheKey($category->id);
        $childCategoryProductsCacheKey = $this->getCategoryProductsCacheKey($childCategory->id);
        $tagsCacheKey = $this->getTagsCacheKey($product->id);
        $tags2CacheKey = $this->getTagsCacheKey($product2->id);
        $colorsCacheKey = $this->getColorsCacheKey($product->id);
        $colors2CacheKey = $this->getColorsCacheKey($product2->id);
        $anotherProductTagsCacheKey = $this->getTagsCacheKey($anotherProduct->id);
        $anotherProductColorsCacheKey = $this->getColorsCacheKey($anotherProduct->id);
        $this->assertEmpty(Cache::get($categoryShowByIdCacheKey));
        $this->assertEmpty(Cache::get($categoryProductsCacheKey));
        $this->assertEmpty(Cache::get($categoryChildrenCacheKey));
        $this->assertEmpty(Cache::get($childCategoryProductsCacheKey));
        $this->assertEmpty(Cache::get($tagsCacheKey));
        $this->assertEmpty(Cache::get($tags2CacheKey));
        $this->assertEmpty(Cache::get($colorsCacheKey));
        $this->assertEmpty(Cache::get($colors2CacheKey));
        $response = $this->postJson($this->getFilterListUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($categoryShowByIdCacheKey));
        $this->assertNotEmpty(Cache::get($categoryProductsCacheKey));
        $this->assertNotEmpty(Cache::get($categoryChildrenCacheKey));
        $this->assertNotEmpty(Cache::get($childCategoryProductsCacheKey));
        $this->assertNotEmpty(Cache::get($tagsCacheKey));
        $this->assertNotEmpty(Cache::get($tags2CacheKey));
        $this->assertNotEmpty(Cache::get($colorsCacheKey));
        $this->assertNotEmpty(Cache::get($colors2CacheKey));
        $this->assertEmpty(Cache::get($anotherProductTagsCacheKey));
        $this->assertEmpty(Cache::get($anotherProductColorsCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($categoryShowByIdCacheKey));
        $this->assertEmpty(Cache::get($categoryProductsCacheKey));
        $this->assertEmpty(Cache::get($categoryChildrenCacheKey));
        $this->assertEmpty(Cache::get($childCategoryProductsCacheKey));
        $this->assertEmpty(Cache::get($tagsCacheKey));
        $this->assertEmpty(Cache::get($tags2CacheKey));
        $this->assertEmpty(Cache::get($colorsCacheKey));
        $this->assertEmpty(Cache::get($colors2CacheKey));
    }
}
