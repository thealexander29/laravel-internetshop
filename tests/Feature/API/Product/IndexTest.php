<?php

namespace Tests\Feature\API\Product;

use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\Tag;
use App\Services\Product\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(10)->create(['active' => true]);
        $pageSize = 12;
        $page = 1;
        $products = Product::query()
            ->orderBy('sort')
            ->where('active', true)
            ->paginate($pageSize, page: $page);
        $jsonProducts = $products->map(fn ($product) => [
            'id'              => $product->id,
            'title'           => $product->title,
            'description'     => $product->description,
            'content'         => $product->content,
            'sku'             => $product->sku,
            'image_url'       => $product->imageUrl,
            'price'           => $product->price,
            'print_price'     => $product->printPrice,
            'old_price'       => $product->old_price,
            'print_old_price' => $product->printOldPrice,
            'count'           => $product->count,
            'new'             => $product->new,
            'hit'             => $product->hit,
            'sale'            => $product->sale,
            'print_sale'      => $product->printSale,
            'active'          => $product->active,
            'category'        => null,
            'count_reviews'   => count($product->getActiveProductReviews()),
            'average_rating'  => $product->getAverageRating(),
        ])->toArray();
        $response = $this->postJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => $jsonProducts,
        ]);
    }

    public function test_a_product_index_with_empty_products_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->postJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [],
        ]);
    }

    public function test_a_product_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Group::factory(3)->create();
        $createdProducts = Product::factory(10)->create(['active' => true]);
        $tags = Tag::factory(5)->create();
        $colors = Color::factory(5)->create();
        foreach ($createdProducts as $product) {
            $tagsIds = $tags->random(2)->pluck('id')->toArray();
            $product->tags()->attach($tagsIds);
            $colorIds = $colors->random(2)->pluck('id')->toArray();
            $product->colors()->attach($colorIds);
            ProductImage::factory(2)->create([
                'product_id' => $product->id,
            ]);
        }
        $pageSize = 12;
        $page = 1;
        $products = Product::query()
            ->orderBy('sort')
            ->where('active', true)
            ->paginate($pageSize, page: $page);
        $response = $this->postJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => $this->makeJsonIndexProducts($products),
        ]);
    }

    public function test_a_product_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['title' => 'Test category', 'active' => true]);
        Category::factory()->create(['title' => 'Test category 2', 'active' => true]);
        Group::factory(3)->create();
        $product = Product::factory()->create([
            'title'       => 'Test product 1',
            'description' => 'Test description 1',
            'content'     => 'Test content 1',
            'sku'         => 'test_sku_1',
            'price'     => 100,
            'old_price' => 120,
            'count'     => 10,
            'active'    => true,
        ]);
        Product::factory()->create([
            'title'       => 'Test product 2',
            'description' => 'Test description 2',
            'content'     => 'Test content 2',
            'sku'         => 'test_sku_2',
            'active'    => true,
        ]);
        Product::factory()->create([
            'title'       => 'Test product 3',
            'description' => 'Test description 3',
            'content'     => 'Test content 3',
            'sku'         => 'test_sku_3',
            'active'    => true,
        ]);
        $createdProducts = Product::all();
        $tags = Tag::factory(5)->create();
        $colors = Color::factory(5)->create();
        foreach ($createdProducts as $product) {
            $tagsIds = $tags->random(2)->pluck('id')->toArray();
            $product->tags()->attach($tagsIds);
            $colorIds = $colors->random(2)->pluck('id')->toArray();
            $product->colors()->attach($colorIds);
            ProductImage::factory(2)->create([
                'product_id' => $product->id,
            ]);
        }
        $products = Product::query()->where(['id' => $product->id])->get();
        $page = 1;
        $pageSize = 12;
        $sort = 'title-asc';
        $data = [
            'keyword'     => $product->title,
            'categories'  => [$product->category_id],
            'tags'        => $product->tags->pluck('id')->toArray(),
            'colors'      => $product->colors->pluck('id')->toArray(),
            'prices'      => [$product->price, $product->price],
            'new'         => $product->new,
            'hit'         => $product->hit,
            'sale'        => $product->old_price > $product->price,
            'available'   => $product->count > 0,
            'sort'        => $sort,
            'page'        => $page,
            'page_size'   => $pageSize,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJson([
            'data' => $this->makeJsonIndexProducts($products),
        ]);
    }

    public function test_a_product_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(20)->create(['active' => true]);
        $page = 2;
        $pageSize = 5;
        $sort = 'sort';
        $order = 'asc';
        $data = [
            'sort'      => "{$sort}-{$order}",
            'page'      => $page,
            'page_size' => $pageSize,
        ];
        $products = Product::query()->orderBy($sort, $order)->paginate($pageSize, page: $page);
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJson([
            'data' => $this->makeJsonIndexProducts($products),
        ]);
    }

    public function test_a_product_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Product::factory(20)->create();
        $data = [
            'page'      => 'test',
            'page_size' => 'test',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('page');
        $response->assertJsonValidationErrors('page_size');
    }

    public function test_a_product_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(20)->create(['active' => true]);
        $page = 1;
        $pageSize = 12;
        $sort = 'price';
        $order = 'asc';
        $data = [
            'sort'      => "{$sort}-{$order}",
            'page'      => $page,
            'page_size' => $pageSize,
        ];
        $products = Product::query()->orderBy($sort, $order)->paginate($pageSize, page: $page);
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJson([
            'data' => $this->makeJsonIndexProducts($products),
        ]);
    }

    public function test_a_product_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Product::factory(20)->create();
        $data = [
            'sort' => 123,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('sort');
    }

    public function test_a_product_index_with_keyword_is_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'active' => true]);
        $data = [
            'keyword' => $product->title,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_keyword_is_description_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['description' => 'Test product', 'active' => true]);
        $product2 = Product::factory()->create(['description' => 'Test product 2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['description' => 'Test another product', 'active' => true]);
        $data = [
            'keyword' => $product->description,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['description' => $product->description]);
        $response->assertJsonFragment(['description' => $product2->description]);
        $response->assertJsonMissing(['description' => $anotherProduct->description]);
    }

    public function test_a_product_index_with_keyword_is_content_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['content' => 'Test product', 'active' => true]);
        $product2 = Product::factory()->create(['content' => 'Test product 2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['content' => 'Test another product', 'active' => true]);
        $data = [
            'keyword' => $product->content,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['content' => $product->content]);
        $response->assertJsonFragment(['content' => $product2->content]);
        $response->assertJsonMissing(['content' => $anotherProduct->content]);
    }

    public function test_a_product_index_with_keyword_is_sku_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['sku' => 'test_product', 'active' => true]);
        $product2 = Product::factory()->create(['sku' => 'test_product_2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['sku' => 'Test_another_product', 'active' => true]);
        $data = [
            'keyword' => $product->sku,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['sku' => $product->sku]);
        $response->assertJsonFragment(['sku' => $product2->sku]);
        $response->assertJsonMissing(['sku' => $anotherProduct->sku]);
    }

    public function test_a_product_index_with_invalid_types_of_keyword_cannot_be_viewed(): void
    {
        $data = [
            'keyword' => ['test'],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('keyword');
    }

    public function test_a_product_index_with_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['title' => 'Test category', 'parent_id' => null, 'active' => true]);
        Category::factory()->create(['title' => 'Test category 2', 'parent_id' => null, 'active' => true]);
        Category::factory()->create(['title' => 'Test another category', 'parent_id' => null, 'active' => true]);
        $product = Product::factory()->create(['title' => 'Test product', 'category_id' => 1, 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'category_id' => 2, 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'category_id' => 3, 'active' => true]);
        $this->assertNotEquals($product->category_id, $anotherProduct->category_id);
        $this->assertNotEquals($product2->category_id, $anotherProduct->category_id);
        $data = [
            'categories' => [$product->category_id, $product2->category_id],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_invalid_type_of_categories_cannot_be_viewed(): void
    {
        $data = [
            'categories' => 'test_categories',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('categories');
    }

    public function test_a_product_index_with_not_available_categories_cannot_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['title' => 'Test category', 'parent_id' => null, 'active' => true]);
        $anotherCategory = Category::factory()->create([
            'title' => 'Test another category',
            'parent_id' => null,
            'active' => false,
        ]);
        $product = Product::factory()->create([
            'title'       => 'Test product',
            'category_id' => $category->id,
            'active'      => true,
        ]);
        $anotherProduct = Product::factory()->create([
            'title'       => 'Test another product',
            'category_id' => $anotherCategory->id,
            'active'      => true,
        ]);
        $this->assertNotEquals($product->category_id, $anotherProduct->category_id);
        $data = [
            'categories' => [0, -1, 10, $anotherCategory->id],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonMissing(['title' => $product->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_tags_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create(['title' => 'Test tag']);
        $tag2 = Tag::factory()->create(['title' => 'Test tag 2']);
        $anotherTag = Tag::factory()->create(['title' => 'Test another tag']);
        $anotherTag2 = Tag::factory()->create(['title' => 'Test another tag 2']);
        $product = Product::factory()->create(['title' => 'Test product', 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'active' => true]);
        $product->tags()->attach([$tag->id, $tag2->id]);
        $product2->tags()->attach([$tag2->id, $anotherTag->id]);
        $anotherProduct->tags()->attach([$anotherTag->id, $anotherTag2->id]);
        $this->assertNotEquals($product->tags->pluck('id')->toArray(), $anotherProduct->tags->pluck('id')->toArray());
        $this->assertNotEquals($product2->tags->pluck('id')->toArray(), $anotherProduct->tags->pluck('id')->toArray());
        $data = [
            'tags' => [$tag->id, $tag2->id],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_invalid_type_of_tags_cannot_be_viewed(): void
    {
        $data = [
            'tags' => 'test_tags',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('tags');
    }

    public function test_a_product_index_with_colors_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create(['title' => 'Test color']);
        $color2 = Color::factory()->create(['title' => 'Test color 2']);
        $anotherColor = Color::factory()->create(['title' => 'Test another color']);
        $anotherColor2 = Color::factory()->create(['title' => 'Test another color 2']);
        $product = Product::factory()->create(['title' => 'Test product', 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'active' => true]);
        $product->colors()->attach([$color->id, $color2->id]);
        $product2->colors()->attach([$color2->id, $anotherColor->id]);
        $anotherProduct->colors()->attach([$anotherColor->id, $anotherColor2->id]);
        $this->assertNotEquals($product->colors->pluck('id')->toArray(), $anotherProduct->colors->pluck('id')->toArray());
        $this->assertNotEquals($product2->colors->pluck('id')->toArray(), $anotherProduct->colors->pluck('id')->toArray());
        $data = [
            'colors' => [$color->id, $color2->id],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_invalid_type_of_colors_cannot_be_viewed(): void
    {
        $data = [
            'colors' => 'test_colors',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('colors');
    }

    public function test_a_product_index_with_prices_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherProductMin = Product::factory()->create(['title' => 'Test product 1', 'active' => true, 'price' => 100]);
        $productFrom = Product::factory()->create(['title' => 'Test product 2', 'active' => true, 'price' => 200]);
        $productBetween = Product::factory()->create(['title' => 'Test product 3', 'active' => true, 'price' => 300]);
        $productTo = Product::factory()->create(['title' => 'Test product 4', 'active' => true, 'price' => 400]);
        $anotherProductMax = Product::factory()->create(['title' => 'Test product 5', 'active' => true, 'price' => 500]);
        $data = [
            'prices' => [$productFrom->price, $productTo->price],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $productFrom->title]);
        $response->assertJsonFragment(['title' => $productBetween->title]);
        $response->assertJsonFragment(['title' => $productTo->title]);
        $response->assertJsonMissing(['title' => $anotherProductMin->title]);
        $response->assertJsonMissing(['title' => $anotherProductMax->title]);
    }

    public function test_a_product_index_with_new_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'active' => true, 'new' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'active' => true, 'new' => false]);
        $this->assertNotEquals($product->new, $anotherProduct->new);
        $data = [
            'new' => $product->new,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_hit_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'active' => true, 'hit' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'active' => true, 'hit' => false]);
        $this->assertNotEquals($product->hit, $anotherProduct->hit);
        $data = [
            'hit' => $product->hit,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_with_sale_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'title'     => 'Test product',
            'active'    => true,
            'price'     => 100,
            'old_price' => 110,
        ]);
        $anotherProduct = Product::factory()->create([
            'title'     => 'Test another product',
            'active'    => true,
            'price'     => 100,
            'old_price' => null,
        ]);
        $anotherProduct2 = Product::factory()->create([
            'title'     => 'Test another product 2',
            'active'    => true,
            'price'     => 100,
            'old_price' => 100,
        ]);
        $data = [
            'sale' => 1,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
        $response->assertJsonMissing(['title' => $anotherProduct2->title]);
    }

    public function test_a_product_index_with_available_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'title'     => 'Test product',
            'active'    => true,
            'count'     => 10,
        ]);
        $anotherProduct = Product::factory()->create([
            'title'     => 'Test another product',
            'active'    => true,
            'count'     => 0,
        ]);
        $anotherProduct2 = Product::factory()->create([
            'title'     => 'Test another product 2',
            'active'    => true,
            'count'     => null,
        ]);
        $data = [
            'available' => 1,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
        $response->assertJsonMissing(['title' => $anotherProduct2->title]);
    }

    public function test_a_product_index_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'sort' => 20, 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'sort' => 30, 'active' => true]);
        $product3 = Product::factory()->create(['title' => 'Test product 3', 'sort' => 10, 'active' => true]);
        $response = $this->postJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['title' => $product3->title],
                ['title' => $product->title],
                ['title' => $product2->title],
            ],
        ]);
    }

    public function test_a_product_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product', 'active' => true]);
        $product2 = Product::factory()->create(['title' => 'Test product 2', 'active' => true]);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product', 'active' => false]);
        $response = $this->postJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['title' => $product2->title]);
        $response->assertJsonMissing(['title' => $anotherProduct->title]);
    }

    public function test_a_product_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(2)->create(['active' => true]);
        Product::factory(5)->create(['active' => true]);
        $pageSize = 12;
        $page = 1;
        $products = Product::query()
            ->orderBy('sort')
            ->where('active', true)
            ->paginate($pageSize, page: $page);
        $data = [];
        $this->partialMock(ProductService::class, function (MockInterface $mock) use ($products) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadProducts')->once()->andReturn($products);
        });
        $keysCacheKey = $this->getKeysCacheKey();
        $indexCacheKey = $this->getIndexCacheKey($data);
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($indexCacheKey));
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($keysCacheKey));
        $this->assertEquals($products, Cache::get($indexCacheKey));
        $response2 = $this->postJson($this->getIndexUri(), $data);
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($indexCacheKey));
    }
}
