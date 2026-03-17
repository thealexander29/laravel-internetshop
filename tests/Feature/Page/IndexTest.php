<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $pages = Page::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($pages->pluck('id')->toArray());
        $response->assertSeeText($pages->pluck('title')->toArray());
        $response->assertSeeText($pages->pluck('code')->toArray());
        $response->assertSeeHtml($pages->pluck('background_image')->toArray());
        $response->assertSeeText($pages->pluck('parent_id')->toArray());
        $response->assertSeeText($pages->pluck('created_at')->toArray());
        $response->assertSeeText($pages->pluck('updated_at')->toArray());
    }

    public function test_a_page_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_index_with_empty_pages_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_page_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Page::query()->create([
            'title' => 'Parent page',
            'code'  => 'parent_page',
        ]);
        Page::factory(20)->create([
            'parent_id' => 1,
        ]);
        $currentPage = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $page = Page::query()->find(5);
        $createdDate = date('Y-m-d', $page->created_at->timestamp);
        $updatedDate = date('Y-m-d', $page->updated_at->timestamp);
        $data = [
            'page'       => $currentPage,
            'per_page'   => $perPage,
            'sort'       => $sort,
            'order'      => $order,
            'id'         => $page->id,
            'title'      => $page->title,
            'code'       => $page->code,
            'parents'    => [$page->parent_id],
            'created_at' => [$createdDate, $createdDate],
            'updated_at' => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = Page::getFilter($data);
        $pages = Page::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $currentPage);
        $this->assertEquals($pages->pluck('id')->toArray(), [$page->id]);
        $response->assertSeeText($pages->pluck('id')->toArray());
        $response->assertSeeText($pages->pluck('title')->toArray());
        $response->assertSeeText($pages->pluck('code')->toArray());
        $response->assertSeeHtml($pages->pluck('background_image')->toArray());
        $response->assertSeeText($pages->pluck('parent_id')->toArray());
        $response->assertSeeText($pages->pluck('created_at')->toArray());
        $response->assertSeeText($pages->pluck('updated_at')->toArray());
    }

    public function test_a_page_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Page::factory(20)->create();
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
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $pages = Page::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($pages->pluck('id')->toArray());
        $response->assertSeeText($pages->pluck('title')->toArray());
    }

    public function test_a_page_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Page::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Page::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Page::factory(20)->create();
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
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $pages = Page::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($pages->pluck('id')->toArray());
        $response->assertSeeTextInOrder($pages->pluck('title')->toArray());
    }

    public function test_a_page_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Page::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Page::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create();
        $anotherPage = Page::factory()->create();
        $this->assertNotEquals($page->id, $anotherPage->id);
        $data = [
            'id' => $page->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$page->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPage->id}\"");
    }

    public function test_a_page_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create(['title' => 'Test page']);
        $page2 = Page::factory()->create(['title' => 'Test page 2']);
        $anotherPage = Page::factory()->create(['title' => 'Test another page']);
        $this->assertNotEquals($page->title, $anotherPage->title);
        $data = [
            'title' => $page->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$page->id}\"");
        $response->assertSeeHtml("data-title=\"{$page->title}\"");
        $response->assertSeeHtml("data-id=\"{$page2->id}\"");
        $response->assertSeeHtml("data-title=\"{$page2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPage->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherPage->title}\"");
    }

    public function test_a_page_index_with_invalid_types_of_title_cannot_be_viewed(): void
    {
        $data = [
            'title' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_code_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create(['code' => 'test_page']);
        $anotherPage = Page::factory()->create(['code' => 'test_another_page']);
        $this->assertNotEquals($page->code, $anotherPage->code);
        $data = [
            'code' => $page->code,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$page->id}\"");
        $response->assertSeeHtml("data-code=\"{$page->code}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPage->id}\"");
        $response->assertDontSeeHtml("data-code=\"{$anotherPage->code}\"");
    }

    public function test_a_page_index_with_invalid_types_of_code_cannot_be_viewed(): void
    {
        $data = [
            'code' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_parents_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Page::query()->create([
            'title' => 'Parent page',
            'code'  => 'parent_page',
        ]);
        $page = Page::factory()->create(['title' => 'Test page', 'parent_id' => 1]);
        $page2 = Page::factory()->create(['title' => 'Test page 2', 'parent_id' => 2]);
        $anotherPage = Page::factory()->create(['title' => 'Test another page', 'parent_id' => 3]);
        $this->assertNotEquals($page->parent_id, $anotherPage->parent_id);
        $this->assertNotEquals($page2->parent_id, $anotherPage->parent_id);
        $data = [
            'parents' => [$page->parent_id, $page2->parent_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$page->id}\"");
        $response->assertSeeHtml("data-parent=\"{$page->parent->title}\"");
        $response->assertSeeHtml("data-id=\"{$page2->id}\"");
        $response->assertSeeHtml("data-parent=\"{$page2->parent->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPage->id}\"");
        $response->assertDontSeeHtml("data-parent=\"{$anotherPage->parent->title}\"");
    }

    public function test_a_page_index_with_invalid_types_of_parents_cannot_be_viewed(): void
    {
        $data = [
            'parents' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherPageMin = Page::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $pageFrom = Page::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $pageBetween = Page::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $pageTo = Page::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherPageMax = Page::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $pageFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $pageTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$pageFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$pageFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$pageBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$pageBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$pageTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$pageTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPageMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherPageMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPageMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherPageMax->created_at}\"");
    }

    public function test_a_page_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_page_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherPageMin = Page::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $pageFrom = Page::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $pageBetween = Page::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $pageTo = Page::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherPageMax = Page::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $pageFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $pageTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('page.index');
        $response->assertSeeText('Страницы сайта');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$pageFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$pageFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$pageBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$pageBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$pageTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$pageTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPageMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherPageMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherPageMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherPageMax->updated_at}\"");
    }

    public function test_a_page_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
