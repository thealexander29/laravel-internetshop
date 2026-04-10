<?php

namespace Tests\Feature\Order;

use App\Mail\Order\UpdateStatusMail;
use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

class UpdatePaymentStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_paid_by_admin(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('paid', $updatedOrder->payment_status);
    }

    public function test_an_order_cannot_paid_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_paid_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_not_available_value_of_status_cannot_paid(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->payment_status, $updatedOrder->payment_status);
    }

    public function test_an_order_with_payment_is_balance_can_paid(): void
    {
        $this->withoutExceptionHandling();
        $balance = 1000;
        $total = 200;
        $user = User::factory()->create(['balance' => $balance]);
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
            'total'          => $total,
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals('paid', $updatedOrder->payment_status);
        $this->assertEquals($balance - $total, $updatedUser->balance);
    }

    public function test_an_order_with_payment_is_balance_and_total_is_expensive_cannot_paid(): void
    {
        $this->withoutExceptionHandling();
        $balance = 1000;
        $total = 2000;
        $user = User::factory()->create(['balance' => $balance]);
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
            'total'          => $total,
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($order->payment_status, $updatedOrder->payment_status);
        $this->assertEquals($balance, $updatedUser->balance);
    }

    public function test_an_order_with_payment_is_balance_and_status_is_waiting_for_payment_can_paid(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
        $balance = 1000;
        $total = 200;
        $user = User::factory()->create(['balance' => $balance]);
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'waiting_for_payment',
            'payment_status' => 'not_paid',
            'total'          => $total,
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals('ready_to_issue', $updatedOrder->status);
        $this->assertEquals('paid', $updatedOrder->payment_status);
        $this->assertEquals($balance - $total, $updatedUser->balance);
        Mail::assertSent(function (UpdateStatusMail $updateStatusMail) use ($updatedOrder) {
            return $updateStatusMail->hasTo($updatedOrder->contact->email)
                && $updateStatusMail->hasSubject('Изменение статуса заказа')
                && $updateStatusMail->assertSeeInText("Заказ #{$updatedOrder->id} обновлен.")
                && $updateStatusMail->assertSeeInText($updatedOrder->statusTitle)
                && $updateStatusMail->assertSeeInText($updatedOrder->paymentStatusTitle)
                && $updateStatusMail->assertSeeInHtml('/personal');
        });
    }

    public function test_an_order_with_invalid_type_of_id_cannot_paid(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_paid(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusPayUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_can_refund_by_admin(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('not_paid', $updatedOrder->payment_status);
    }

    public function test_an_order_cannot_refund_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->patch($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_refund_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->patch($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_not_available_value_of_status_cannot_refund(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->payment_status, $updatedOrder->payment_status);
    }

    public function test_an_order_with_payment_is_balance_can_refund(): void
    {
        $this->withoutExceptionHandling();
        $balance = 1000;
        $total = 200;
        $user = User::factory()->create(['balance' => $balance]);
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'paid',
            'total'          => $total,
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
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusRefundUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals('not_paid', $updatedOrder->payment_status);
        $this->assertEquals($balance + $total, $updatedUser->balance);
    }

    public function test_an_order_with_invalid_type_of_id_cannot_refund(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusRefundUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_refund(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdatePaymentStatusRefundUri(10));
        $response->assertNotFound();
    }
}
