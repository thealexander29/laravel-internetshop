<?php

namespace Tests\Feature\Color;

use App\Models\Color;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $colors = Color::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('color.index');
        $response->assertSeeText('Цвета');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($colors->pluck('id')->toArray());
        $response->assertSeeText($colors->pluck('title')->toArray());
        $response->assertSeeText($colors->pluck('rgb_value')->toArray());
        $response->assertSeeText($colors->pluck('created_at')->toArray());
        $response->assertSeeText($colors->pluck('updated_at')->toArray());
    }

    public function test_a_color_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_index_with_empty_colors_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('color.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_color_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Color::factory(20)->create();
        $page = 1;
        $perPage = 1;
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
        $response->assertViewIs('color.index');
        $response->assertSeeText('Цвета');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $colors = Color::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($colors->pluck('id')->toArray());
        $response->assertSeeText($colors->pluck('title')->toArray());
        $response->assertSeeText($colors->pluck('rgb_value')->toArray());
        $response->assertSeeText($colors->pluck('created_at')->toArray());
        $response->assertSeeText($colors->pluck('updated_at')->toArray());
    }

    public function test_a_color_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Color::factory(20)->create();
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
        $response->assertViewIs('color.index');
        $response->assertSeeText('Цвета');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $colors = Color::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($colors->pluck('id')->toArray());
        $response->assertSeeText($colors->pluck('title')->toArray());
    }

    public function test_a_color_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Color::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_color_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Color::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_color_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Color::factory(20)->create();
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
        $response->assertViewIs('color.index');
        $response->assertSeeText('Цвета');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $colors = Color::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($colors->pluck('id')->toArray());
        $response->assertSeeTextInOrder($colors->pluck('title')->toArray());
    }

    public function test_a_color_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Color::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_color_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Color::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
