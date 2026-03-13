<?php

namespace Tests\Feature\Product;

use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $products = Product::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($products->pluck('id')->toArray());
        $response->assertSeeText($products->pluck('title')->toArray());
        $response->assertSeeText($products->pluck('sku')->toArray());
        $response->assertSeeHtml($products->pluck('preview_image')->toArray());
        $response->assertSeeHtml($products->pluck('price')->toArray());
        $response->assertSeeHtml($products->pluck('old_price')->toArray());
        $response->assertSeeHtml($products->pluck('count')->toArray());
        $response->assertSeeText($products->pluck('category_id')->toArray());
        $response->assertSeeText($products->pluck('activeTitle')->toArray());
        $response->assertSeeText($products->pluck('sort')->toArray());
        $response->assertSeeText($products->pluck('created_at')->toArray());
        $response->assertSeeText($products->pluck('updated_at')->toArray());
    }

    public function test_a_product_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_index_with_empty_products_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_product_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(5)->create();
        Group::factory(5)->create();
        $products = Product::factory(20)->create();
        $tags = Tag::factory(5)->create();
        $colors = Color::factory(5)->create();
        foreach ($products as $product) {
            $tagsIds = $tags->random(2)->pluck('id')->toArray();
            $product->tags()->attach($tagsIds);
            $colorIds = $colors->random(2)->pluck('id')->toArray();
            $product->colors()->attach($colorIds);
            ProductImage::factory(2)->create([
                'product_id' => $product->id,
            ]);
        }
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $product = Product::query()->find(5);
        $createdDate = date('Y-m-d', $product->created_at->timestamp);
        $updatedDate = date('Y-m-d', $product->updated_at->timestamp);
        $data = [
            'page'        => $page,
            'per_page'    => $perPage,
            'sort'        => $sort,
            'order'       => $order,
            'id'          => $product->id,
            'keyword'     => $product->title,
            'prices'      => [$product->price, $product->price],
            'counts'      => [$product->count, $product->count],
            'new'         => $product->new,
            'hit'         => $product->hit,
            'active'      => $product->active,
            'categories'  => [$product->category_id],
            'tags'        => $product->tags->pluck('id')->toArray(),
            'colors'      => $product->colors->pluck('id')->toArray(),
            'groups'      => [$product->group_id],
            'sorts'       => [$product->sort, $product->sort],
            'created_at'  => [$createdDate, $createdDate],
            'updated_at'  => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = Product::getFilter($data);
        $products = Product::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($products->pluck('id')->toArray(), [$product->id]);
        $response->assertSeeText($products->pluck('id')->toArray());
        $response->assertSeeText($products->pluck('title')->toArray());
        $response->assertSeeText($products->pluck('sku')->toArray());
        $response->assertSeeHtml($products->pluck('preview_image')->toArray());
        $response->assertSeeHtml($products->pluck('price')->toArray());
        $response->assertSeeHtml($products->pluck('old_price')->toArray());
        $response->assertSeeHtml($products->pluck('count')->toArray());
        $response->assertSeeText($products->pluck('category_id')->toArray());
        $response->assertSeeText($products->pluck('activeTitle')->toArray());
        $response->assertSeeText($products->pluck('sort')->toArray());
        $response->assertSeeText($products->pluck('created_at')->toArray());
        $response->assertSeeText($products->pluck('updated_at')->toArray());
    }

    public function test_a_product_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(20)->create();
        $page = 2;
        $perPage = 5;
        $sort = 'id';
        $order = 'desc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $products = Product::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($products->pluck('id')->toArray());
        $response->assertSeeText($products->pluck('title')->toArray());
    }

    public function test_a_product_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Product::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Product::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(20)->create();
        $page = 1;
        $perPage = 10;
        $sort = 'title';
        $order = 'asc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $products = Product::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($products->pluck('id')->toArray());
        $response->assertSeeTextInOrder($products->pluck('title')->toArray());
    }

    public function test_a_product_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Product::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Product::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $this->assertNotEquals($product->id, $anotherProduct->id);
        $data = [
            'id' => $product->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_keyword_is_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['title' => 'Test product']);
        $product2 = Product::factory()->create(['title' => 'Test product 2']);
        $anotherProduct = Product::factory()->create(['title' => 'Test another product']);
        $this->assertNotEquals($product->title, $anotherProduct->title);
        $data = [
            'keyword' => $product->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-title=\"{$product->title}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertSeeHtml("data-title=\"{$product2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherProduct->title}\"");
    }

    public function test_a_product_index_with_keyword_is_description_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['description' => 'Test product']);
        $product2 = Product::factory()->create(['description' => 'Test product 2']);
        $anotherProduct = Product::factory()->create(['description' => 'Test another product']);
        $this->assertNotEquals($product->description, $anotherProduct->description);
        $data = [
            'keyword' => $product->description,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_keyword_is_content_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['content' => 'Test product']);
        $product2 = Product::factory()->create(['content' => 'Test product 2']);
        $anotherProduct = Product::factory()->create(['content' => 'Test another product']);
        $this->assertNotEquals($product->content, $anotherProduct->content);
        $data = [
            'keyword' => $product->content,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_keyword_is_sku_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['sku' => 'test_product']);
        $product2 = Product::factory()->create(['sku' => 'test_product_2']);
        $anotherProduct = Product::factory()->create(['sku' => 'Test_another_product']);
        $this->assertNotEquals($product->sku, $anotherProduct->sku);
        $data = [
            'keyword' => $product->sku,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-sku=\"{$product->sku}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertSeeHtml("data-sku=\"{$product2->sku}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
        $response->assertDontSeeHtml("data-sku=\"{$anotherProduct->sku}\"");
    }

    public function test_a_product_index_with_invalid_types_of_keyword_cannot_be_viewed(): void
    {
        $data = [
            'keyword' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_prices_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherProductMin = Product::factory()->create(['price' => 100]);
        $productFrom = Product::factory()->create(['price' => 200]);
        $productBetween = Product::factory()->create(['price' => 300]);
        $productTo = Product::factory()->create(['price' => 400]);
        $anotherProductMax = Product::factory()->create(['price' => 500]);
        $data = [
            'prices' => [$productFrom->price, $productTo->price],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productFrom->id}\"");
        $response->assertSeeHtml("data-price=\"{$productFrom->price}\"");
        $response->assertSeeHtml("data-id=\"{$productBetween->id}\"");
        $response->assertSeeHtml("data-price=\"{$productBetween->price}\"");
        $response->assertSeeHtml("data-id=\"{$productTo->id}\"");
        $response->assertSeeHtml("data-price=\"{$productTo->price}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMin->id}\"");
        $response->assertDontSeeHtml("data-price=\"{$anotherProductMin->price}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMax->id}\"");
        $response->assertDontSeeHtml("data-price=\"{$anotherProductMax->price}\"");
    }

    public function test_a_product_index_with_invalid_types_of_prices_cannot_be_viewed(): void
    {
        $data = [
            'prices' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_counts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherProductMin = Product::factory()->create(['count' => 10]);
        $productFrom = Product::factory()->create(['count' => 20]);
        $productBetween = Product::factory()->create(['count' => 30]);
        $productTo = Product::factory()->create(['count' => 40]);
        $anotherProductMax = Product::factory()->create(['count' => 50]);
        $data = [
            'counts' => [$productFrom->count, $productTo->count],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productFrom->id}\"");
        $response->assertSeeHtml("data-count=\"{$productFrom->count}\"");
        $response->assertSeeHtml("data-id=\"{$productBetween->id}\"");
        $response->assertSeeHtml("data-count=\"{$productBetween->count}\"");
        $response->assertSeeHtml("data-id=\"{$productTo->id}\"");
        $response->assertSeeHtml("data-count=\"{$productTo->count}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMin->id}\"");
        $response->assertDontSeeHtml("data-count=\"{$anotherProductMin->count}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMax->id}\"");
        $response->assertDontSeeHtml("data-count=\"{$anotherProductMax->count}\"");
    }

    public function test_a_product_index_with_invalid_types_of_counts_cannot_be_viewed(): void
    {
        $data = [
            'counts' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_new_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['new' => true]);
        $anotherProduct = Product::factory()->create(['new' => false]);
        $this->assertNotEquals($product->new, $anotherProduct->new);
        $data = [
            'new' => $product->new,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_invalid_types_of_new_cannot_be_viewed(): void
    {
        $data = [
            'new' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_hit_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['hit' => true]);
        $anotherProduct = Product::factory()->create(['hit' => false]);
        $this->assertNotEquals($product->hit, $anotherProduct->hit);
        $data = [
            'hit' => $product->hit,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_invalid_types_of_hit_cannot_be_viewed(): void
    {
        $data = [
            'hit' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => true]);
        $anotherProduct = Product::factory()->create(['active' => false]);
        $this->assertNotEquals($product->active, $anotherProduct->active);
        $data = [
            'active' => $product->active,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-activeTitle=\"{$product->activeTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
        $response->assertDontSeeHtml("data-activeTitle=\"{$anotherProduct->activeTitle}\"");
    }

    public function test_a_product_index_with_invalid_types_of_active_cannot_be_viewed(): void
    {
        $data = [
            'active' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['title' => 'Test category']);
        Category::factory()->create(['title' => 'Test category 2']);
        Category::factory()->create(['title' => 'Test another category']);
        $product = Product::factory()->create(['category_id' => 1]);
        $product2 = Product::factory()->create(['category_id' => 2]);
        $anotherProduct = Product::factory()->create(['category_id' => 3]);
        $this->assertNotEquals($product->category_id, $anotherProduct->category_id);
        $this->assertNotEquals($product2->category_id, $anotherProduct->category_id);
        $data = [
            'categories' => [$product->category_id, $product2->category_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-category=\"{$product->category->title}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertSeeHtml("data-category=\"{$product2->category->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
        $response->assertDontSeeHtml("data-category=\"{$anotherProduct->category->title}\"");
    }

    public function test_a_product_index_with_invalid_types_of_categories_cannot_be_viewed(): void
    {
        $data = [
            'categories' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_tags_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create(['title' => 'Test tag']);
        $tag2 = Tag::factory()->create(['title' => 'Test tag 2']);
        $anotherTag = Tag::factory()->create(['title' => 'Test another tag']);
        $anotherTag2 = Tag::factory()->create(['title' => 'Test another tag 2']);
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $product->tags()->attach([$tag->id, $tag2->id]);
        $product2->tags()->attach([$tag2->id, $anotherTag->id]);
        $anotherProduct->tags()->attach([$anotherTag->id, $anotherTag2->id]);
        $this->assertNotEquals($product->tags->pluck('id')->toArray(), $anotherProduct->tags->pluck('id')->toArray());
        $this->assertNotEquals($product2->tags->pluck('id')->toArray(), $anotherProduct->tags->pluck('id')->toArray());
        $data = [
            'tags' => [$tag->id, $tag2->id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_invalid_types_of_tags_cannot_be_viewed(): void
    {
        $data = [
            'tags' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_colors_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create(['title' => 'Test color']);
        $color2 = Color::factory()->create(['title' => 'Test color 2']);
        $anotherColor = Color::factory()->create(['title' => 'Test another color']);
        $anotherColor2 = Color::factory()->create(['title' => 'Test another color 2']);
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $product->colors()->attach([$color->id, $color2->id]);
        $product2->colors()->attach([$color2->id, $anotherColor->id]);
        $anotherProduct->colors()->attach([$anotherColor->id, $anotherColor2->id]);
        $this->assertNotEquals($product->colors->pluck('id')->toArray(), $anotherProduct->colors->pluck('id')->toArray());
        $this->assertNotEquals($product2->colors->pluck('id')->toArray(), $anotherProduct->colors->pluck('id')->toArray());
        $data = [
            'colors' => [$color->id, $color2->id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_invalid_types_of_colors_cannot_be_viewed(): void
    {
        $data = [
            'colors' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_groups_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Group::factory()->create(['title' => 'Test group']);
        Group::factory()->create(['title' => 'Test group 2']);
        Group::factory()->create(['title' => 'Test another group']);
        $product = Product::factory()->create(['group_id' => 1]);
        $product2 = Product::factory()->create(['group_id' => 2]);
        $anotherProduct = Product::factory()->create(['group_id' => 3]);
        $this->assertNotEquals($product->group_id, $anotherProduct->group_id);
        $this->assertNotEquals($product2->group_id, $anotherProduct->group_id);
        $data = [
            'groups' => [$product->group_id, $product2->group_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$product->id}\"");
        $response->assertSeeHtml("data-id=\"{$product2->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProduct->id}\"");
    }

    public function test_a_product_index_with_invalid_types_of_groups_cannot_be_viewed(): void
    {
        $data = [
            'groups' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_sorts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherProductMin = Product::factory()->create(['sort' => -100]);
        $productFrom = Product::factory()->create(['sort' => -50]);
        $productBetween = Product::factory()->create(['sort' => 10]);
        $productTo = Product::factory()->create(['sort' => 50]);
        $anotherProductMax = Product::factory()->create(['sort' => 100]);
        $data = [
            'sorts' => [$productFrom->sort, $productTo->sort],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productFrom->id}\"");
        $response->assertSeeHtml("data-sort=\"{$productFrom->sort}\"");
        $response->assertSeeHtml("data-id=\"{$productBetween->id}\"");
        $response->assertSeeHtml("data-sort=\"{$productBetween->sort}\"");
        $response->assertSeeHtml("data-id=\"{$productTo->id}\"");
        $response->assertSeeHtml("data-sort=\"{$productTo->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMin->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherProductMin->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMax->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherProductMax->sort}\"");
    }

    public function test_a_product_index_with_invalid_types_of_sorts_cannot_be_viewed(): void
    {
        $data = [
            'sorts' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherProductMin = Product::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $productFrom = Product::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $productBetween = Product::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $productTo = Product::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherProductMax = Product::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $productFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $productTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$productFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$productBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$productBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$productTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$productTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherProductMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherProductMax->created_at}\"");
    }

    public function test_a_product_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherProductMin = Product::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $productFrom = Product::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $productBetween = Product::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $productTo = Product::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherProductMax = Product::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $productFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $productTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product.index');
        $response->assertSeeText('Продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$productFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$productBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$productBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$productTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$productTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherProductMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherProductMax->updated_at}\"");
    }

    public function test_a_product_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
