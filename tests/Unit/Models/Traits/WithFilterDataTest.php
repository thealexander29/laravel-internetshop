<?php

namespace Models\Traits;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithFilterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_model_can_scope_filter(): void
    {
        $category = Category::factory()->create();
        $categoryFilter = $category->getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $builder = Category::query();
        $this->assertInstanceOf(Builder::class, $category->scopeFilter($builder, $categoryFilter));
    }

    public function test_a_model_can_get_by_data(): void
    {
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $data = [
            'page'       => $page,
            'per_page'   => $perPage,
            'sort'       => $sort,
            'order'      => $order,
        ];
        $filter = Category::getFilter($data);
        $categories = Category::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($categories, Category::getByData($data, true));
    }

    public function test_a_model_can_check_is_valid_data(): void
    {
        $this->assertTrue(Category::isValidData([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]));
        $this->assertFalse(Category::isValidData([
            'page'     => -1,
            'per_page' => -1,
            'sort'     => 'test',
            'order'    => 'test',
        ]));
    }
}
