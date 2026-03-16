<?php

namespace Tests\Feature\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        $productReviews = ProductReview::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($productReviews->pluck('id')->toArray());
        $response->assertSeeText($productReviews->pluck('title')->toArray());
        $response->assertSeeText($productReviews->pluck('product_id')->toArray());
        $response->assertSeeText($productReviews->pluck('user_id')->toArray());
        $response->assertSeeText($productReviews->pluck('user_name')->toArray());
        $response->assertSeeText($productReviews->pluck('rating')->toArray());
        $response->assertSeeText($productReviews->pluck('activeTitle')->toArray());
        $response->assertSeeText($productReviews->pluck('created_at')->toArray());
        $response->assertSeeText($productReviews->pluck('updated_at')->toArray());
    }

    public function test_a_product_review_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_index_with_empty_product_reviews_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_product_review_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $productReview = ProductReview::query()->find(5);
        $createdDate = date('Y-m-d', $productReview->created_at->timestamp);
        $updatedDate = date('Y-m-d', $productReview->updated_at->timestamp);
        $data = [
            'page'        => $page,
            'per_page'    => $perPage,
            'sort'        => $sort,
            'order'       => $order,
            'id'          => $productReview->id,
            'keyword'     => $productReview->title,
            'ratings'     => [$productReview->rating, $productReview->rating],
            'active'      => $productReview->active,
            'products'    => [$productReview->product_id],
            'user_id'     => $productReview->user_id,
            'user_name'   => $productReview->user_name,
            'created_at'  => [$createdDate, $createdDate],
            'updated_at'  => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = ProductReview::getFilter($data);
        $productReviews = ProductReview::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($productReviews->pluck('id')->toArray(), [$productReview->id]);
        $response->assertSeeText($productReviews->pluck('id')->toArray());
        $response->assertSeeText($productReviews->pluck('title')->toArray());
        $response->assertSeeText($productReviews->pluck('product_id')->toArray());
        $response->assertSeeText($productReviews->pluck('user_id')->toArray());
        $response->assertSeeText($productReviews->pluck('user_name')->toArray());
        $response->assertSeeText($productReviews->pluck('rating')->toArray());
        $response->assertSeeText($productReviews->pluck('activeTitle')->toArray());
        $response->assertSeeText($productReviews->pluck('created_at')->toArray());
        $response->assertSeeText($productReviews->pluck('updated_at')->toArray());
    }

    public function test_a_product_review_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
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
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $productReviews = ProductReview::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($productReviews->pluck('id')->toArray());
        $response->assertSeeText($productReviews->pluck('title')->toArray());
    }

    public function test_a_product_review_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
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
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $productReviews = ProductReview::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($productReviews->pluck('id')->toArray());
        $response->assertSeeTextInOrder($productReviews->pluck('title')->toArray());
    }

    public function test_a_product_review_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Product::factory()->count(5)->create();
        User::factory()->count(5)->create();
        ProductReview::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $productReview = ProductReview::factory()->create();
        $anotherProductReview = ProductReview::factory()->create();
        $this->assertNotEquals($productReview->id, $anotherProductReview->id);
        $data = [
            'id' => $productReview->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $productReview = ProductReview::factory()->create(['title' => 'Test product review']);
        $productReview2 = ProductReview::factory()->create(['title' => 'Test product review 2']);
        $anotherProductReview = ProductReview::factory()->create(['title' => 'Test another product review']);
        $this->assertNotEquals($productReview->title, $anotherProductReview->title);
        $data = [
            'title' => $productReview->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertSeeHtml("data-title=\"{$productReview->title}\"");
        $response->assertSeeHtml("data-id=\"{$productReview2->id}\"");
        $response->assertSeeHtml("data-title=\"{$productReview2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherProductReview->title}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_title_cannot_be_viewed(): void
    {
        $data = [
            'title' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_ratings_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $anotherProductReviewMin = ProductReview::factory()->create(['rating' => 1]);
        $productReviewFrom = ProductReview::factory()->create(['rating' => 2]);
        $productReviewBetween = ProductReview::factory()->create(['rating' => 3]);
        $productReviewTo = ProductReview::factory()->create(['rating' => 4]);
        $anotherProductReviewMax = ProductReview::factory()->create(['rating' => 5]);
        $data = [
            'ratings' => [$productReviewFrom->rating, $productReviewTo->rating],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReviewFrom->id}\"");
        $response->assertSeeHtml("data-rating=\"{$productReviewFrom->rating}\"");
        $response->assertSeeHtml("data-id=\"{$productReviewBetween->id}\"");
        $response->assertSeeHtml("data-rating=\"{$productReviewBetween->rating}\"");
        $response->assertSeeHtml("data-id=\"{$productReviewTo->id}\"");
        $response->assertSeeHtml("data-rating=\"{$productReviewTo->rating}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReviewMin->id}\"");
        $response->assertDontSeeHtml("data-rating=\"{$anotherProductReviewMin->rating}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReviewMax->id}\"");
        $response->assertDontSeeHtml("data-rating=\"{$anotherProductReviewMax->rating}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_ratings_cannot_be_viewed(): void
    {
        $data = [
            'ratings' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $productReview = ProductReview::factory()->create(['active' => true]);
        $anotherProductReview = ProductReview::factory()->create(['active' => false]);
        $this->assertNotEquals($productReview->active, $anotherProductReview->active);
        $data = [
            'active' => $productReview->active,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertSeeHtml("data-activeTitle=\"{$productReview->activeTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
        $response->assertDontSeeHtml("data-activeTitle=\"{$anotherProductReview->activeTitle}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_active_cannot_be_viewed(): void
    {
        $data = [
            'active' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_products_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Product::factory()->create(['title' => 'Test product']);
        Product::factory()->create(['title' => 'Test product 2']);
        Product::factory()->create(['title' => 'Test another product']);
        $productReview = ProductReview::factory()->create(['product_id' => 1]);
        $productReview2 = ProductReview::factory()->create(['product_id' => 2]);
        $anotherProductReview = ProductReview::factory()->create(['product_id' => 3]);
        $this->assertNotEquals($productReview->product_id, $anotherProductReview->product_id);
        $this->assertNotEquals($productReview2->product_id, $anotherProductReview->product_id);
        $data = [
            'products' => [$productReview->product_id, $productReview2->product_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertSeeHtml("data-product=\"{$productReview->product->title}\"");
        $response->assertSeeHtml("data-id=\"{$productReview2->id}\"");
        $response->assertSeeHtml("data-product=\"{$productReview2->product->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
        $response->assertDontSeeHtml("data-product=\"{$anotherProductReview->product->title}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_products_cannot_be_viewed(): void
    {
        $data = [
            'products' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_user_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->create(['name' => 'Test user']);
        User::factory()->create(['name' => 'Test another user']);
        $productReview = ProductReview::factory()->create(['user_id' => 1]);
        $anotherProductReview = ProductReview::factory()->create(['user_id' => 2]);
        $this->assertNotEquals($productReview->user_id, $anotherProductReview->user_id);
        $data = [
            'user_id' => $productReview->user_id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertSeeHtml("data-user=\"{$productReview->user->name}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
        $response->assertDontSeeHtml("data-user=\"{$anotherProductReview->user->name}\"");
    }

    public function test_a_product_review_index_with_user_id_can_be_viewed_by_manager(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->create(['name' => 'Test user']);
        User::factory()->create(['name' => 'Test another user']);
        $productReview = ProductReview::factory()->create(['user_id' => 1]);
        $anotherProductReview = ProductReview::factory()->create(['user_id' => 2]);
        $this->assertNotEquals($productReview->user_id, $anotherProductReview->user_id);
        $data = [
            'user_id' => $productReview->user_id,
        ];
        $response = $this->actingAsManager()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertSeeHtml("data-user_id=\"{$productReview->user_id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
        $response->assertDontSeeHtml("data-user_id=\"{$anotherProductReview->user_id}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_user_id_cannot_be_viewed(): void
    {
        $data = [
            'user_id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_user_name_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $productReview = ProductReview::factory()->create(['user_name' => 'Test user name']);
        $productReview2 = ProductReview::factory()->create(['user_name' => 'Test user name 2']);
        $anotherProductReview = ProductReview::factory()->create(['user_name' => 'Test another user name']);
        $this->assertNotEquals($productReview->user_name, $anotherProductReview->user_name);
        $data = [
            'user_name' => $productReview->user_name,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReview->id}\"");
        $response->assertSeeHtml("data-user_name=\"{$productReview->user_name}\"");
        $response->assertSeeHtml("data-id=\"{$productReview2->id}\"");
        $response->assertSeeHtml("data-user_name=\"{$productReview2->user_name}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReview->id}\"");
        $response->assertDontSeeHtml("data-user_name=\"{$anotherProductReview->user_name}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_user_name_cannot_be_viewed(): void
    {
        $data = [
            'user_name' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $anotherProductReviewMin = ProductReview::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $productReviewFrom = ProductReview::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $productReviewBetween = ProductReview::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $productReviewTo = ProductReview::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherProductReviewMax = ProductReview::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $productReviewFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $productReviewTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReviewFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$productReviewFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$productReviewBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$productReviewBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$productReviewTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$productReviewTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReviewMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherProductReviewMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReviewMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherProductReviewMax->created_at}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_product_review_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->count(2)->create();
        User::factory()->count(2)->create();
        $anotherProductReviewMin = ProductReview::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $productReviewFrom = ProductReview::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $productReviewBetween = ProductReview::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $productReviewTo = ProductReview::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherProductReviewMax = ProductReview::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $productReviewFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $productReviewTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('product_review.index');
        $response->assertSeeText('Отзывы на продукты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$productReviewFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$productReviewFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$productReviewBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$productReviewBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$productReviewTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$productReviewTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReviewMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherProductReviewMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherProductReviewMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherProductReviewMax->updated_at}\"");
    }

    public function test_a_product_review_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
