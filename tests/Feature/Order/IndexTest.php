<?php

namespace Tests\Feature\Order;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $orders = Order::factory()->count(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeText($orders->pluck('id')->toArray());
        $response->assertSeeText($orders->pluck('shipping_id')->toArray());
        $response->assertSeeText($orders->pluck('payment_id')->toArray());
        $response->assertSeeText($orders->pluck('statusTitle')->toArray());
        $response->assertSeeText($orders->pluck('paymentStatusTitle')->toArray());
        $response->assertSeeText($orders->pluck('total')->toArray());
        $response->assertSeeText($orders->pluck('created_at')->toArray());
        $response->assertSeeText($orders->pluck('updated_at')->toArray());
    }

    public function test_an_order_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_index_with_empty_orders_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_an_order_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $page = 1;
        $perPage = 1;
        $sort = 'total';
        $sortOrder = 'asc';
        $order = Order::query()->find(5);
        $createdDate = date('Y-m-d', $order->created_at->timestamp);
        $updatedDate = date('Y-m-d', $order->updated_at->timestamp);
        $data = [
            'page'             => $page,
            'per_page'         => $perPage,
            'sort'             => $sort,
            'order'            => $sortOrder,
            'id'               => $order->id,
            'user_id'          => $order->user_id,
            'shippings'        => [$order->shipping_id],
            'payments'         => [$order->payment_id],
            'statuses'         => [$order->status],
            'payment_statuses' => [$order->payment_status],
            'totals'           => [$order->total, $order->total],
            'created_at'       => [$createdDate, $createdDate],
            'updated_at'       => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $filter = Order::getFilter($data);
        $orders = Order::query()->orderBy($sort, $sortOrder)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($orders->pluck('id')->toArray(), [$order->id]);
        $response->assertSeeText($orders->pluck('id')->toArray());
        $response->assertSeeText($orders->pluck('shipping_id')->toArray());
        $response->assertSeeText($orders->pluck('payment_id')->toArray());
        $response->assertSeeText($orders->pluck('statusTitle')->toArray());
        $response->assertSeeText($orders->pluck('paymentStatusTitle')->toArray());
        $response->assertSeeText($orders->pluck('total')->toArray());
        $response->assertSeeText($orders->pluck('created_at')->toArray());
        $response->assertSeeText($orders->pluck('updated_at')->toArray());
    }

    public function test_an_order_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $page = 2;
        $perPage = 5;
        $sort = 'id';
        $sortOrder = 'desc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $sortOrder,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $orders = Order::query()->orderBy($sort, $sortOrder)->paginate($perPage, page: $page);
        $response->assertSeeText($orders->pluck('id')->toArray());
    }

    public function test_an_order_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $page = 1;
        $perPage = 10;
        $sort = 'total';
        $sortOrder = 'asc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $sortOrder,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $orders = Order::query()->orderBy($sort, $sortOrder)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($orders->pluck('id')->toArray());
        $response->assertSeeTextInOrder($orders->pluck('total')->toArray());
    }

    public function test_an_order_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        User::factory()->count(5)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $order = Order::factory()->create();
        $anotherOrder = Order::factory()->create();
        $this->assertNotEquals($order->id, $anotherOrder->id);
        $data = [
            'id' => $order->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$order->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrder->id}\"");
    }

    public function test_an_order_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_user_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $order = Order::factory()->create(['user_id' => 1]);
        $anotherOrder = Order::factory()->create(['user_id' => 2]);
        $this->assertNotEquals($order->user_id, $anotherOrder->user_id);
        $data = [
            'user_id' => $order->user_id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$order->id}\"");
        $response->assertSeeHtml("data-user=\"{$order->user->name}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrder->id}\"");
        $response->assertDontSeeHtml("data-user=\"{$anotherOrder->user->name}\"");
    }

    public function test_an_order_index_with_invalid_types_of_user_id_cannot_be_viewed(): void
    {
        $data = [
            'user_id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_shippings_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Shipping::query()->create(['title' => 'Test shipping', 'code' => 'test_shipping']);
        Shipping::query()->create(['title' => 'Test shipping 2', 'code' => 'test_shipping_2']);
        Shipping::query()->create(['title' => 'Test another shipping', 'code' => 'test_another_shipping']);
        User::factory()->count(2)->create();
        Payment::factory()->count(2)->create();
        $order = Order::factory()->create(['shipping_id' => 1]);
        $order2 = Order::factory()->create(['shipping_id' => 2]);
        $anotherOrder = Order::factory()->create(['shipping_id' => 3]);
        $this->assertNotEquals($order->shipping_id, $anotherOrder->shipping_id);
        $this->assertNotEquals($order2->shipping_id, $anotherOrder->shipping_id);
        $data = [
            'shippings' => [$order->shipping_id, $order2->shipping_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$order->id}\"");
        $response->assertSeeHtml("data-shipping=\"{$order->shipping->title}\"");
        $response->assertSeeHtml("data-id=\"{$order2->id}\"");
        $response->assertSeeHtml("data-shipping=\"{$order2->shipping->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrder->id}\"");
        $response->assertDontSeeHtml("data-shipping=\"{$anotherOrder->shipping->title}\"");
    }

    public function test_an_order_index_with_invalid_types_of_shippings_cannot_be_viewed(): void
    {
        $data = [
            'shippings' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_payments_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Payment::query()->create(['title' => 'Test payment', 'code' => 'test_payment']);
        Payment::query()->create(['title' => 'Test payment 2', 'code' => 'test_payment_2']);
        Payment::query()->create(['title' => 'Test another payment', 'code' => 'test_another_payment']);
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        $order = Order::factory()->create(['payment_id' => 1]);
        $order2 = Order::factory()->create(['payment_id' => 2]);
        $anotherOrder = Order::factory()->create(['payment_id' => 3]);
        $this->assertNotEquals($order->payment_id, $anotherOrder->payment_id);
        $this->assertNotEquals($order2->payment_id, $anotherOrder->payment_id);
        $data = [
            'payments' => [$order->payment_id, $order2->payment_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$order->id}\"");
        $response->assertSeeHtml("data-payment=\"{$order->payment->title}\"");
        $response->assertSeeHtml("data-id=\"{$order2->id}\"");
        $response->assertSeeHtml("data-payment=\"{$order2->payment->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrder->id}\"");
        $response->assertDontSeeHtml("data-payment=\"{$anotherOrder->payment->title}\"");
    }

    public function test_an_order_index_with_invalid_types_of_payments_cannot_be_viewed(): void
    {
        $data = [
            'payments' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_statuses_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $order = Order::factory()->create(['status' => 'test_status']);
        $order2 = Order::factory()->create(['status' => 'test_status_2']);
        $anotherOrder = Order::factory()->create(['status' => 'test_another_status']);
        $this->assertNotEquals($order->status, $anotherOrder->status);
        $this->assertNotEquals($order2->status, $anotherOrder->status);
        $data = [
            'statuses' => [$order->status, $order2->status],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$order->id}\"");
        $response->assertSeeHtml("data-statusTitle=\"{$order->statusTitle}\"");
        $response->assertSeeHtml("data-id=\"{$order2->id}\"");
        $response->assertSeeHtml("data-statusTitle=\"{$order2->statusTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrder->id}\"");
        $response->assertDontSeeHtml("data-statusTitle=\"{$anotherOrder->statusTitle}\"");
    }

    public function test_an_order_index_with_invalid_types_of_statuses_cannot_be_viewed(): void
    {
        $data = [
            'statuses' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_payment_statuses_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $order = Order::factory()->create(['payment_status' => 'test_payment_status']);
        $order2 = Order::factory()->create(['payment_status' => 'test_payment_status_2']);
        $anotherOrder = Order::factory()->create(['payment_status' => 'test_another_payment_status']);
        $this->assertNotEquals($order->payment_status, $anotherOrder->payment_status);
        $this->assertNotEquals($order2->payment_status, $anotherOrder->payment_status);
        $data = [
            'payment_statuses' => [$order->payment_status, $order2->payment_status],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$order->id}\"");
        $response->assertSeeHtml("data-paymentStatusTitle=\"{$order->paymentStatusTitle}\"");
        $response->assertSeeHtml("data-id=\"{$order2->id}\"");
        $response->assertSeeHtml("data-paymentStatusTitle=\"{$order2->paymentStatusTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrder->id}\"");
        $response->assertDontSeeHtml("data-paymentStatusTitle=\"{$anotherOrder->paymentStatusTitle}\"");
    }

    public function test_an_order_index_with_invalid_types_of_payment_statuses_cannot_be_viewed(): void
    {
        $data = [
            'payment_statuses' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_totals_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $anotherOrderMin = Order::factory()->create(['total' => 1000]);
        $orderFrom = Order::factory()->create(['total' => 2000]);
        $orderBetween = Order::factory()->create(['total' => 3000]);
        $orderTo = Order::factory()->create(['total' => 4000]);
        $anotherOrderMax = Order::factory()->create(['total' => 5000]);
        $data = [
            'totals' => [$orderFrom->total, $orderTo->total],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$orderFrom->id}\"");
        $response->assertSeeHtml("data-total=\"{$orderFrom->total}\"");
        $response->assertSeeHtml("data-id=\"{$orderBetween->id}\"");
        $response->assertSeeHtml("data-total=\"{$orderBetween->total}\"");
        $response->assertSeeHtml("data-id=\"{$orderTo->id}\"");
        $response->assertSeeHtml("data-total=\"{$orderTo->total}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrderMin->id}\"");
        $response->assertDontSeeHtml("data-total=\"{$anotherOrderMin->total}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrderMax->id}\"");
        $response->assertDontSeeHtml("data-total=\"{$anotherOrderMax->total}\"");
    }

    public function test_an_order_index_with_invalid_types_of_totals_cannot_be_viewed(): void
    {
        $data = [
            'totals' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $anotherOrderMin = Order::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $orderFrom = Order::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $orderBetween = Order::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $orderTo = Order::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherOrderMax = Order::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $orderFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $orderTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$orderFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$orderFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$orderBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$orderBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$orderTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$orderTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrderMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherOrderMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrderMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherOrderMax->created_at}\"");
    }

    public function test_an_order_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_an_order_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->count(2)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        $anotherOrderMin = Order::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $orderFrom = Order::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $orderBetween = Order::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $orderTo = Order::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherOrderMax = Order::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $orderFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $orderTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertSeeText('Заказы');
        $response->assertSeeHtml("data-id=\"{$orderFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$orderFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$orderBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$orderBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$orderTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$orderTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrderMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherOrderMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherOrderMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherOrderMax->updated_at}\"");
    }

    public function test_an_order_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
