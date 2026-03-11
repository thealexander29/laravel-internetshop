<?php

namespace Tests\Feature\Category;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $categories = Category::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($categories->pluck('id')->toArray());
        $response->assertSeeText($categories->pluck('title')->toArray());
        $response->assertSeeText($categories->pluck('code')->toArray());
        $response->assertSeeHtml($categories->pluck('preview_image')->toArray());
        $response->assertSeeHtml($categories->pluck('background_image')->toArray());
        $response->assertSeeText($categories->pluck('parent_id')->toArray());
        $response->assertSeeText($categories->pluck('activeTitle')->toArray());
        $response->assertSeeText($categories->pluck('sort')->toArray());
        $response->assertSeeText($categories->pluck('created_at')->toArray());
        $response->assertSeeText($categories->pluck('updated_at')->toArray());
    }

    public function test_a_category_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_index_with_empty_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_category_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
            'code'  => 'parent_category',
        ]);
        Category::factory(20)->create([
            'parent_id' => 1,
        ]);
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $category = Category::query()->find(5);
        $createdDate = date('Y-m-d', $category->created_at->timestamp);
        $updatedDate = date('Y-m-d', $category->updated_at->timestamp);
        $data = [
            'page'       => $page,
            'per_page'   => $perPage,
            'sort'       => $sort,
            'order'      => $order,
            'id'         => $category->id,
            'title'      => $category->title,
            'code'       => $category->code,
            'parents'    => [$category->parent_id],
            'active'     => $category->active,
            'sorts'      => [$category->sort, $category->sort],
            'created_at' => [$createdDate, $createdDate],
            'updated_at' => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = Category::getFilter($data);
        $categories = Category::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($categories->pluck('id')->toArray(), [$category->id]);
        $response->assertSeeText($categories->pluck('id')->toArray());
        $response->assertSeeText($categories->pluck('title')->toArray());
        $response->assertSeeText($categories->pluck('code')->toArray());
        $response->assertSeeHtml($categories->pluck('preview_image')->toArray());
        $response->assertSeeHtml($categories->pluck('background_image')->toArray());
        $response->assertSeeText($categories->pluck('parent_id')->toArray());
        $response->assertSeeText($categories->pluck('activeTitle')->toArray());
        $response->assertSeeText($categories->pluck('sort')->toArray());
        $response->assertSeeText($categories->pluck('created_at')->toArray());
        $response->assertSeeText($categories->pluck('updated_at')->toArray());
    }

    public function test_a_category_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(20)->create();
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
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $categories = Category::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($categories->pluck('id')->toArray());
        $response->assertSeeText($categories->pluck('title')->toArray());
    }

    public function test_a_category_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Category::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Category::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(20)->create();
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
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $categories = Category::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($categories->pluck('id')->toArray());
        $response->assertSeeTextInOrder($categories->pluck('title')->toArray());
    }

    public function test_a_category_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Category::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Category::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        $this->assertNotEquals($category->id, $anotherCategory->id);
        $data = [
            'id' => $category->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$category->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategory->id}\"");
    }

    public function test_a_category_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['title' => 'Test category']);
        $category2 = Category::factory()->create(['title' => 'Test category 2']);
        $anotherCategory = Category::factory()->create(['title' => 'Test another category']);
        $this->assertNotEquals($category->title, $anotherCategory->title);
        $data = [
            'title' => $category->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$category->id}\"");
        $response->assertSeeHtml("data-title=\"{$category->title}\"");
        $response->assertSeeHtml("data-id=\"{$category2->id}\"");
        $response->assertSeeHtml("data-title=\"{$category2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategory->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherCategory->title}\"");
    }

    public function test_a_category_index_with_invalid_types_of_title_cannot_be_viewed(): void
    {
        $data = [
            'title' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_code_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['code' => 'test_category']);
        $anotherCategory = Category::factory()->create(['code' => 'test_another_category']);
        $this->assertNotEquals($category->code, $anotherCategory->code);
        $data = [
            'code' => $category->code,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$category->id}\"");
        $response->assertSeeHtml("data-code=\"{$category->code}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategory->id}\"");
        $response->assertDontSeeHtml("data-code=\"{$anotherCategory->code}\"");
    }

    public function test_a_category_index_with_invalid_types_of_code_cannot_be_viewed(): void
    {
        $data = [
            'code' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_parents_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
            'code'  => 'parent_category',
        ]);
        $category = Category::factory()->create(['title' => 'Test category', 'parent_id' => 1]);
        $category2 = Category::factory()->create(['title' => 'Test category 2', 'parent_id' => 2]);
        $anotherCategory = Category::factory()->create(['title' => 'Test another category', 'parent_id' => 3]);
        $this->assertNotEquals($category->parent_id, $anotherCategory->parent_id);
        $this->assertNotEquals($category2->parent_id, $anotherCategory->parent_id);
        $data = [
            'parents' => [$category->parent_id, $category2->parent_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$category->id}\"");
        $response->assertSeeHtml("data-parent=\"{$category->parent->title}\"");
        $response->assertSeeHtml("data-id=\"{$category2->id}\"");
        $response->assertSeeHtml("data-parent=\"{$category2->parent->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategory->id}\"");
        $response->assertDontSeeHtml("data-parent=\"{$anotherCategory->parent->title}\"");
    }

    public function test_a_category_index_with_invalid_types_of_parents_cannot_be_viewed(): void
    {
        $data = [
            'parents' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true]);
        $anotherCategory = Category::factory()->create(['active' => false]);
        $this->assertNotEquals($category->active, $anotherCategory->active);
        $data = [
            'active' => $category->active,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$category->id}\"");
        $response->assertSeeHtml("data-activeTitle=\"{$category->activeTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategory->id}\"");
        $response->assertDontSeeHtml("data-activeTitle=\"{$anotherCategory->activeTitle}\"");
    }

    public function test_a_category_index_with_invalid_types_of_active_cannot_be_viewed(): void
    {
        $data = [
            'active' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_sorts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherCategoryMin = Category::factory()->create(['sort' => -100]);
        $categoryFrom = Category::factory()->create(['sort' => -50]);
        $categoryBetween = Category::factory()->create(['sort' => 10]);
        $categoryTo = Category::factory()->create(['sort' => 50]);
        $anotherCategoryMax = Category::factory()->create(['sort' => 100]);
        $data = [
            'sorts' => [$categoryFrom->sort, $categoryTo->sort],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$categoryFrom->id}\"");
        $response->assertSeeHtml("data-sort=\"{$categoryFrom->sort}\"");
        $response->assertSeeHtml("data-id=\"{$categoryBetween->id}\"");
        $response->assertSeeHtml("data-sort=\"{$categoryBetween->sort}\"");
        $response->assertSeeHtml("data-id=\"{$categoryTo->id}\"");
        $response->assertSeeHtml("data-sort=\"{$categoryTo->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategoryMin->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherCategoryMin->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategoryMax->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherCategoryMax->sort}\"");
    }

    public function test_a_category_index_with_invalid_types_of_sorts_cannot_be_viewed(): void
    {
        $data = [
            'sorts' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherCategoryMin = Category::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $categoryFrom = Category::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $categoryBetween = Category::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $categoryTo = Category::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherCategoryMax = Category::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $categoryFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $categoryTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$categoryFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$categoryFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$categoryBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$categoryBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$categoryTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$categoryTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategoryMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherCategoryMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategoryMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherCategoryMax->created_at}\"");
    }

    public function test_a_category_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_category_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherCategoryMin = Category::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $categoryFrom = Category::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $categoryBetween = Category::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $categoryTo = Category::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherCategoryMax = Category::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $categoryFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $categoryTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('category.index');
        $response->assertSeeText('Категории');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$categoryFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$categoryFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$categoryBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$categoryBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$categoryTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$categoryTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategoryMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherCategoryMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherCategoryMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherCategoryMax->updated_at}\"");
    }

    public function test_a_category_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
