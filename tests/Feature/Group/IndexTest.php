<?php

namespace Tests\Feature\Group;

use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_group_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $groups = Group::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('group.index');
        $response->assertSeeText('Группы');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($groups->pluck('id')->toArray());
        $response->assertSeeText($groups->pluck('title')->toArray());
        $response->assertSeeText($groups->pluck('created_at')->toArray());
        $response->assertSeeText($groups->pluck('updated_at')->toArray());
    }

    public function test_a_group_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_index_with_empty_groups_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('group.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_group_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Group::factory(20)->create();
        $page = 2;
        $perPage = 5;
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
        $response->assertViewIs('group.index');
        $response->assertSeeText('Группы');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $groups = Group::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($groups->pluck('id')->toArray());
        $response->assertSeeText($groups->pluck('title')->toArray());
        $response->assertSeeText($groups->pluck('created_at')->toArray());
        $response->assertSeeText($groups->pluck('updated_at')->toArray());
    }

    public function test_a_group_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Group::factory(20)->create();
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
        $response->assertViewIs('group.index');
        $response->assertSeeText('Группы');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $groups = Group::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($groups->pluck('id')->toArray());
        $response->assertSeeText($groups->pluck('title')->toArray());
    }

    public function test_a_group_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Group::factory(20)->create();
        $invalidData = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_group_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Group::factory(20)->create();
        $invalidData = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_group_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Group::factory(20)->create();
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
        $response->assertViewIs('group.index');
        $response->assertSeeText('Группы');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $groups = Group::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($groups->pluck('id')->toArray());
        $response->assertSeeTextInOrder($groups->pluck('title')->toArray());
    }

    public function test_a_group_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Group::factory(20)->create();
        $invalidData = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_group_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Group::factory(20)->create();
        $invalidData = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }
}
