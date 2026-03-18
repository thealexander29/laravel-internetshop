<?php

namespace Tests\Feature\Order;

use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertSeeHtml($this->getEditUri($order->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertSeeHtml('Продвинуть');
        $response->assertSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertSeeHtml('Завершить');
        $response->assertDontSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertDontSeeHtml('Перезапустить');
        $response->assertSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertSeeHtml('Отменить');
        $response->assertSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertSeeHtml('Принять оплату');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertDontSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
        $response->assertSeeText($order->contact->name);
        $response->assertSeeText($order->contact->surname);
        $response->assertSeeText($order->contact->patronymic);
        $response->assertSeeText($order->contact->email);
        $response->assertSeeHtml(htmlspecialchars($order->contact->address));
        $response->assertSeeText($order->products->pluck('product_id')->toArray());
        $response->assertSeeText($order->products->pluck('title')->toArray());
        $response->assertSeeText($order->products->pluck('sku')->toArray());
        $response->assertSeeHtml($order->products->pluck('preview_image')->toArray());
        $response->assertSeeText($order->products->pluck('price')->toArray());
        $response->assertSeeText($order->products->pluck('old_price')->toArray());
        $response->assertSeeText($order->products->pluck('quantity')->toArray());
        $response->assertSeeText($order->products->pluck('sub_total')->toArray());
        $response->assertSeeText($order->products->pluck('discount')->toArray());
        $response->assertSeeText($order->products->pluck('total')->toArray());
        $response->assertSeeText($order->shipping->title);
        $response->assertSeeText($order->payment->title);
        $response->assertSeeText($order->statusTitle);
        $response->assertSeeText($order->paymentStatusTitle);
        $response->assertSeeText($order->sub_total);
        $response->assertSeeText($order->discount);
        $response->assertSeeText($order->delivery);
        $response->assertSeeText($order->total);
        $response->assertSeeText($order->created_at);
        $response->assertSeeText($order->updated_at);
    }

    public function test_an_order_show_cannot_be_viewed_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->get($this->getShowUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_show_cannot_be_viewed_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_show_can_be_viewed_by_manager(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create([
            'order_id'   => $order->id,
            'name'       => 'Test order contact name',
            'surname'    => 'Test order contact surname',
            'patronymic' => 'Test order contact patronymic',
            'email'      => 'test_order_contact_email@test.ru',
            'address'    => 'Test order contact address',
        ]);
        $response = $this->actingAsManager()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertSeeHtml($this->getEditUri($order->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertSeeHtml('Продвинуть');
        $response->assertSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertSeeHtml('Завершить');
        $response->assertDontSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertDontSeeHtml('Перезапустить');
        $response->assertSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertSeeHtml('Отменить');
        $response->assertSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertSeeHtml('Принять оплату');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertDontSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
        $response->assertSeeText($order->user_id);
        $response->assertDontSeeText($order->contact->name);
        $response->assertDontSeeText($order->contact->surname);
        $response->assertDontSeeText($order->contact->patronymic);
        $response->assertDontSeeText($order->contact->email);
        $response->assertDontSeeHtml(htmlspecialchars($order->contact->address));
        $response->assertSeeText($order->products->pluck('product_id')->toArray());
        $response->assertSeeText($order->products->pluck('title')->toArray());
        $response->assertSeeText($order->products->pluck('sku')->toArray());
        $response->assertSeeHtml($order->products->pluck('preview_image')->toArray());
        $response->assertSeeText($order->products->pluck('price')->toArray());
        $response->assertSeeText($order->products->pluck('old_price')->toArray());
        $response->assertSeeText($order->products->pluck('quantity')->toArray());
        $response->assertSeeText($order->products->pluck('sub_total')->toArray());
        $response->assertSeeText($order->products->pluck('discount')->toArray());
        $response->assertSeeText($order->products->pluck('total')->toArray());
        $response->assertSeeText($order->shipping->title);
        $response->assertSeeText($order->payment->title);
        $response->assertSeeText($order->statusTitle);
        $response->assertSeeText($order->paymentStatusTitle);
        $response->assertSeeText($order->sub_total);
        $response->assertSeeText($order->discount);
        $response->assertSeeText($order->delivery);
        $response->assertSeeText($order->total);
        $response->assertSeeText($order->created_at);
        $response->assertSeeText($order->updated_at);
    }

    public function test_an_order_show_without_valid_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'test_shipping']);
        $payment = Payment::factory()->create(['code' => 'test_payment']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'test_status',
            'payment_status' => 'test_payment_status',
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertSeeHtml($this->getEditUri($order->id));
        $response->assertSeeText('Редактировать');
        $this->assertFalse($order->isValid);
        $response->assertSeeText('Заказ невалидный');
        $response->assertSeeText($order->error);
        $response->assertSeeText($order->id);
        $response->assertSeeText($order->user_id);
        $response->assertSeeText($order->shipping->title);
        $response->assertSeeText($order->payment->title);
        $response->assertSeeText($order->statusTitle);
        $response->assertSeeText($order->paymentStatusTitle);
        $response->assertSeeText($order->sub_total);
        $response->assertSeeText($order->discount);
        $response->assertSeeText($order->delivery);
        $response->assertSeeText($order->total);
        $response->assertSeeText($order->created_at);
        $response->assertSeeText($order->updated_at);
    }

    public function test_an_order_show_with_status_in_process_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'in_process',
            'payment_status' => 'not_paid',
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertSeeHtml($this->getEditUri($order->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertSeeHtml('Продвинуть');
        $response->assertSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertSeeHtml('Завершить');
        $response->assertSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertSeeHtml('Перезапустить');
        $response->assertSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertSeeHtml('Отменить');
        $response->assertSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertSeeHtml('Принять оплату');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertDontSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
    }

    public function test_an_order_show_with_status_completed_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'completed',
            'payment_status' => 'paid',
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertDontSeeHtml($this->getEditUri($order->id));
        $response->assertDontSeeText('Редактировать');
        $response->assertDontSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertDontSeeHtml('Продвинуть');
        $response->assertDontSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertDontSeeHtml('Завершить');
        $response->assertSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertSeeHtml('Перезапустить');
        $response->assertDontSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertDontSeeHtml('Отменить');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertDontSeeHtml('Принять оплату');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertDontSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
    }

    public function test_an_order_show_with_status_canceled_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'canceled',
            'payment_status' => 'not_paid',
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertSeeHtml($this->getEditUri($order->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertDontSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertDontSeeHtml('Продвинуть');
        $response->assertDontSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertDontSeeHtml('Завершить');
        $response->assertSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertSeeHtml('Перезапустить');
        $response->assertDontSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertDontSeeHtml('Отменить');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertDontSeeHtml('Принять оплату');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertDontSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
    }

    public function test_an_order_show_with_payment_status_paid_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'ready_to_issue',
            'payment_status' => 'paid',
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertDontSeeHtml($this->getEditUri($order->id));
        $response->assertDontSeeText('Редактировать');
        $response->assertDontSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertDontSeeHtml('Продвинуть');
        $response->assertSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertSeeHtml('Завершить');
        $response->assertSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertSeeHtml('Перезапустить');
        $response->assertSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertSeeHtml('Отменить');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertDontSeeHtml('Принять оплату');
        $response->assertSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
    }

    public function test_an_order_show_with_payment_is_balance_and_total_is_expensive_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['balance' => 1000]);
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
            'total'          => 2000,
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order', $order);
        $response->assertSeeHtml($this->getEditUri($order->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getUpdateStatusNextUri($order->id));
        $response->assertSeeHtml('Продвинуть');
        $response->assertDontSeeHtml($this->getUpdateStatusCompleteUri($order->id));
        $response->assertDontSeeHtml('Завершить');
        $response->assertDontSeeHtml($this->getUpdateStatusResetUri($order->id));
        $response->assertDontSeeHtml('Перезапустить');
        $response->assertSeeHtml($this->getUpdateStatusCancelUri($order->id));
        $response->assertSeeHtml('Отменить');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertDontSeeHtml('Принять оплату');
        $response->assertDontSeeHtml($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertDontSeeHtml('Вернуть оплату');
        $response->assertSeeText($order->id);
    }

    public function test_an_order_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
