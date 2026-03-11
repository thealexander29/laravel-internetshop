<?php

namespace Tests\Feature\Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tags = Tag::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('tag.index');
        $response->assertSeeText('Теги');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($tags->pluck('id')->toArray());
        $response->assertSeeText($tags->pluck('title')->toArray());
        $response->assertSeeText($tags->pluck('created_at')->toArray());
        $response->assertSeeText($tags->pluck('updated_at')->toArray());
    }

    public function test_a_tag_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_index_with_empty_tags_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('tag.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_tag_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Tag::factory(20)->create();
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
        $response->assertViewIs('tag.index');
        $response->assertSeeText('Теги');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $tags = Tag::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($tags->pluck('id')->toArray());
        $response->assertSeeText($tags->pluck('title')->toArray());
        $response->assertSeeText($tags->pluck('created_at')->toArray());
        $response->assertSeeText($tags->pluck('updated_at')->toArray());
    }

    public function test_a_tag_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Tag::factory(20)->create();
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
        $response->assertViewIs('tag.index');
        $response->assertSeeText('Теги');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $tags = Tag::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($tags->pluck('id')->toArray());
        $response->assertSeeText($tags->pluck('title')->toArray());
    }

    public function test_a_tag_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Tag::factory(20)->create();
        $invalidData = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_tag_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Tag::factory(20)->create();
        $invalidData = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_tag_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Tag::factory(20)->create();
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
        $response->assertViewIs('tag.index');
        $response->assertSeeText('Теги');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $tags = Tag::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($tags->pluck('id')->toArray());
        $response->assertSeeTextInOrder($tags->pluck('title')->toArray());
    }

    public function test_a_tag_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Tag::factory(20)->create();
        $invalidData = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_tag_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Tag::factory(20)->create();
        $invalidData = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($invalidData));
        $response->assertRedirect($this->getIndexUri());
    }
}
