<?php

namespace Tests\Feature\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $categories = Banner::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($categories->pluck('id')->toArray());
        $response->assertSeeText($categories->pluck('title')->toArray());
        $response->assertSeeHtml($categories->pluck('image')->toArray());
        $response->assertSeeText($categories->pluck('product_id')->toArray());
        $response->assertSeeText($categories->pluck('category_id')->toArray());
        $response->assertSeeText($categories->pluck('type')->toArray());
        $response->assertSeeText($categories->pluck('activeTitle')->toArray());
        $response->assertSeeText($categories->pluck('sort')->toArray());
        $response->assertSeeText($categories->pluck('created_at')->toArray());
        $response->assertSeeText($categories->pluck('updated_at')->toArray());
    }

    public function test_a_banner_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_index_with_empty_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_banner_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(5)->create();
        Product::factory(5)->create();
        Banner::factory(20)->create();
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $banner = Banner::query()->find(5);
        $createdDate = date('Y-m-d', $banner->created_at->timestamp);
        $updatedDate = date('Y-m-d', $banner->updated_at->timestamp);
        $data = [
            'page'       => $page,
            'per_page'   => $perPage,
            'sort'       => $sort,
            'order'      => $order,
            'id'         => $banner->id,
            'title'      => $banner->title,
            'products'   => [$banner->product_id],
            'categories' => [$banner->category_id],
            'types'      => [$banner->type],
            'active'     => $banner->active,
            'sorts'      => [$banner->sort, $banner->sort],
            'created_at' => [$createdDate, $createdDate],
            'updated_at' => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = Banner::getFilter($data);
        $categories = Banner::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($categories->pluck('id')->toArray(), [$banner->id]);
        $response->assertSeeText($categories->pluck('id')->toArray());
        $response->assertSeeText($categories->pluck('title')->toArray());
        $response->assertSeeHtml($categories->pluck('image')->toArray());
        $response->assertSeeText($categories->pluck('product_id')->toArray());
        $response->assertSeeText($categories->pluck('category_id')->toArray());
        $response->assertSeeText($categories->pluck('type')->toArray());
        $response->assertSeeText($categories->pluck('activeTitle')->toArray());
        $response->assertSeeText($categories->pluck('sort')->toArray());
        $response->assertSeeText($categories->pluck('created_at')->toArray());
        $response->assertSeeText($categories->pluck('updated_at')->toArray());
    }

    public function test_a_banner_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Banner::factory(20)->create();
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
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $categories = Banner::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($categories->pluck('id')->toArray());
        $response->assertSeeText($categories->pluck('title')->toArray());
    }

    public function test_a_banner_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Banner::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Banner::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Banner::factory(20)->create();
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
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $categories = Banner::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($categories->pluck('id')->toArray());
        $response->assertSeeTextInOrder($categories->pluck('title')->toArray());
    }

    public function test_a_banner_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Banner::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Banner::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create();
        $anotherBanner = Banner::factory()->create();
        $this->assertNotEquals($banner->id, $anotherBanner->id);
        $data = [
            'id' => $banner->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$banner->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBanner->id}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create(['title' => 'Test banner']);
        $banner2 = Banner::factory()->create(['title' => 'Test banner 2']);
        $anotherBanner = Banner::factory()->create(['title' => 'Test another banner']);
        $this->assertNotEquals($banner->title, $anotherBanner->title);
        $data = [
            'title' => $banner->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$banner->id}\"");
        $response->assertSeeHtml("data-title=\"{$banner->title}\"");
        $response->assertSeeHtml("data-id=\"{$banner2->id}\"");
        $response->assertSeeHtml("data-title=\"{$banner2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBanner->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherBanner->title}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_title_cannot_be_viewed(): void
    {
        $data = [
            'title' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_products_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create(['title' => 'Test product']);
        Product::factory()->create(['title' => 'Test product 2']);
        Product::factory()->create(['title' => 'Test another product']);
        $banner = Banner::factory()->create(['title' => 'Test banner', 'product_id' => 1]);
        $banner2 = Banner::factory()->create(['title' => 'Test banner 2', 'product_id' => 2]);
        $anotherBanner = Banner::factory()->create(['title' => 'Test another banner', 'product_id' => 3]);
        $this->assertNotEquals($banner->product_id, $anotherBanner->product_id);
        $this->assertNotEquals($banner2->product_id, $anotherBanner->product_id);
        $data = [
            'products' => [$banner->product_id, $banner2->product_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$banner->id}\"");
        $response->assertSeeHtml("data-product=\"{$banner->product->title}\"");
        $response->assertSeeHtml("data-id=\"{$banner2->id}\"");
        $response->assertSeeHtml("data-product=\"{$banner2->product->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBanner->id}\"");
        $response->assertDontSeeHtml("data-product=\"{$anotherBanner->product->title}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_products_cannot_be_viewed(): void
    {
        $data = [
            'products' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['title' => 'Test category']);
        Category::factory()->create(['title' => 'Test category 2']);
        Category::factory()->create(['title' => 'Test another category']);
        $banner = Banner::factory()->create(['title' => 'Test banner', 'category_id' => 1]);
        $banner2 = Banner::factory()->create(['title' => 'Test banner 2', 'category_id' => 2]);
        $anotherBanner = Banner::factory()->create(['title' => 'Test another banner', 'category_id' => 3]);
        $this->assertNotEquals($banner->category_id, $anotherBanner->category_id);
        $this->assertNotEquals($banner2->category_id, $anotherBanner->category_id);
        $data = [
            'categories' => [$banner->category_id, $banner2->category_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$banner->id}\"");
        $response->assertSeeHtml("data-category=\"{$banner->category->title}\"");
        $response->assertSeeHtml("data-id=\"{$banner2->id}\"");
        $response->assertSeeHtml("data-category=\"{$banner2->category->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBanner->id}\"");
        $response->assertDontSeeHtml("data-category=\"{$anotherBanner->category->title}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_categories_cannot_be_viewed(): void
    {
        $data = [
            'categories' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_types_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create(['type' => 'tile']);
        $banner2 = Banner::factory()->create(['type' => 'section']);
        $anotherBanner = Banner::factory()->create(['type' => 'main']);
        $this->assertNotEquals($banner->type, $anotherBanner->type);
        $this->assertNotEquals($banner2->type, $anotherBanner->type);
        $data = [
            'types' => [$banner->type, $banner2->type],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$banner->id}\"");
        $response->assertSeeHtml("data-type=\"{$banner->type}\"");
        $response->assertSeeHtml("data-id=\"{$banner2->id}\"");
        $response->assertSeeHtml("data-type=\"{$banner2->type}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBanner->id}\"");
        $response->assertDontSeeHtml("data-type=\"{$anotherBanner->type}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_types_cannot_be_viewed(): void
    {
        $data = [
            'types' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create(['active' => true]);
        $anotherBanner = Banner::factory()->create(['active' => false]);
        $this->assertNotEquals($banner->active, $anotherBanner->active);
        $data = [
            'active' => $banner->active,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$banner->id}\"");
        $response->assertSeeHtml("data-activeTitle=\"{$banner->activeTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBanner->id}\"");
        $response->assertDontSeeHtml("data-activeTitle=\"{$anotherBanner->activeTitle}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_active_cannot_be_viewed(): void
    {
        $data = [
            'active' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_sorts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherBannerMin = Banner::factory()->create(['sort' => -100]);
        $bannerFrom = Banner::factory()->create(['sort' => -50]);
        $bannerBetween = Banner::factory()->create(['sort' => 10]);
        $bannerTo = Banner::factory()->create(['sort' => 50]);
        $anotherBannerMax = Banner::factory()->create(['sort' => 100]);
        $data = [
            'sorts' => [$bannerFrom->sort, $bannerTo->sort],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$bannerFrom->id}\"");
        $response->assertSeeHtml("data-sort=\"{$bannerFrom->sort}\"");
        $response->assertSeeHtml("data-id=\"{$bannerBetween->id}\"");
        $response->assertSeeHtml("data-sort=\"{$bannerBetween->sort}\"");
        $response->assertSeeHtml("data-id=\"{$bannerTo->id}\"");
        $response->assertSeeHtml("data-sort=\"{$bannerTo->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBannerMin->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherBannerMin->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBannerMax->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherBannerMax->sort}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_sorts_cannot_be_viewed(): void
    {
        $data = [
            'sorts' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherBannerMin = Banner::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $bannerFrom = Banner::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $bannerBetween = Banner::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $bannerTo = Banner::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherBannerMax = Banner::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $bannerFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $bannerTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$bannerFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$bannerFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$bannerBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$bannerBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$bannerTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$bannerTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBannerMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherBannerMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBannerMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherBannerMax->created_at}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_banner_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherBannerMin = Banner::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $bannerFrom = Banner::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $bannerBetween = Banner::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $bannerTo = Banner::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherBannerMax = Banner::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $bannerFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $bannerTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('banner.index');
        $response->assertSeeText('Баннеры');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$bannerFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$bannerFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$bannerBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$bannerBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$bannerTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$bannerTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBannerMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherBannerMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherBannerMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherBannerMax->updated_at}\"");
    }

    public function test_a_banner_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
