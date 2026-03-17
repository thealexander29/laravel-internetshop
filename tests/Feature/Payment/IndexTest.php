<?php

namespace Tests\Feature\Payment;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $payments = Payment::factory(2)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('payment.index');
        $response->assertSeeText('Оплаты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($payments->pluck('id')->toArray());
        $response->assertSeeText($payments->pluck('title')->toArray());
        $response->assertSeeText($payments->pluck('code')->toArray());
        $response->assertSeeText($payments->pluck('created_at')->toArray());
        $response->assertSeeText($payments->pluck('updated_at')->toArray());
    }

    public function test_a_payment_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_index_with_empty_payments_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('payment.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_payment_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Payment::factory(2)->create();
        Payment::factory(18)->create();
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
        $response->assertViewIs('payment.index');
        $response->assertSeeText('Оплаты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $payments = Payment::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($payments->pluck('id')->toArray());
        $response->assertSeeText($payments->pluck('title')->toArray());
        $response->assertSeeText($payments->pluck('code')->toArray());
        $response->assertSeeText($payments->pluck('created_at')->toArray());
        $response->assertSeeText($payments->pluck('updated_at')->toArray());
    }

    public function test_a_payment_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Payment::factory(2)->create();
        Payment::factory(18)->create();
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
        $response->assertViewIs('payment.index');
        $response->assertSeeText('Оплаты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $payments = Payment::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($payments->pluck('id')->toArray());
        $response->assertSeeText($payments->pluck('title')->toArray());
    }

    public function test_a_payment_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Payment::factory(2)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_payment_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Payment::factory(2)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_payment_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Payment::factory(2)->create();
        Payment::factory(18)->create();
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
        $response->assertViewIs('payment.index');
        $response->assertSeeText('Оплаты');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $payments = Payment::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($payments->pluck('id')->toArray());
        $response->assertSeeTextInOrder($payments->pluck('title')->toArray());
    }

    public function test_a_payment_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Payment::factory(2)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_payment_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Payment::factory(2)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
