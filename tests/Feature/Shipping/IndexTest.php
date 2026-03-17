<?php

namespace Tests\Feature\Shipping;

use App\Models\Shipping;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $shippings = Shipping::factory(3)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('shipping.index');
        $response->assertSeeText('Доставки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($shippings->pluck('id')->toArray());
        $response->assertSeeText($shippings->pluck('title')->toArray());
        $response->assertSeeText($shippings->pluck('code')->toArray());
        $response->assertSeeText($shippings->pluck('created_at')->toArray());
        $response->assertSeeText($shippings->pluck('updated_at')->toArray());
    }

    public function test_a_shipping_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_index_with_empty_shippings_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('shipping.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_shipping_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Shipping::factory(3)->create();
        Shipping::factory(17)->create();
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
        $response->assertViewIs('shipping.index');
        $response->assertSeeText('Доставки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $shippings = Shipping::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($shippings->pluck('id')->toArray());
        $response->assertSeeText($shippings->pluck('title')->toArray());
        $response->assertSeeText($shippings->pluck('code')->toArray());
        $response->assertSeeText($shippings->pluck('created_at')->toArray());
        $response->assertSeeText($shippings->pluck('updated_at')->toArray());
    }

    public function test_a_shipping_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Shipping::factory(3)->create();
        Shipping::factory(17)->create();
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
        $response->assertViewIs('shipping.index');
        $response->assertSeeText('Доставки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $shippings = Shipping::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($shippings->pluck('id')->toArray());
        $response->assertSeeText($shippings->pluck('title')->toArray());
    }

    public function test_a_shipping_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Shipping::factory(3)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_shipping_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Shipping::factory(3)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_shipping_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Shipping::factory(3)->create();
        Shipping::factory(17)->create();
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
        $response->assertViewIs('shipping.index');
        $response->assertSeeText('Доставки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $shippings = Shipping::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($shippings->pluck('id')->toArray());
        $response->assertSeeTextInOrder($shippings->pluck('title')->toArray());
    }

    public function test_a_shipping_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Shipping::factory(3)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_shipping_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Shipping::factory(3)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
