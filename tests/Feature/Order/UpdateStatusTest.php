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

class UpdateStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_set_next_status_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusNextUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('in_process', $updatedOrder->status);
        Mail::assertSent(function (UpdateStatusMail $updateStatusMail) use ($updatedOrder) {
            return $updateStatusMail->hasTo($updatedOrder->contact->email)
                && $updateStatusMail->hasSubject('Изменение статуса заказа')
                && $updateStatusMail->assertSeeInText("Заказ #{$updatedOrder->id} обновлен.")
                && $updateStatusMail->assertSeeInText($updatedOrder->statusTitle)
                && $updateStatusMail->assertSeeInText($updatedOrder->paymentStatusTitle)
                && $updateStatusMail->assertSeeInHtml('/personal');
        });
    }

    public function test_an_order_cannot_set_next_status_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->patch($this->getUpdateStatusNextUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_set_next_status_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->patch($this->getUpdateStatusNextUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_not_available_value_of_status_cannot_set_next_status(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusNextUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->status, $updatedOrder->status);
    }

    public function test_an_order_with_invalid_type_of_id_cannot_set_next_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusNextUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_set_next_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusNextUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_can_set_completed_status_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCompleteUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('completed', $updatedOrder->status);
        $this->assertEquals('paid', $updatedOrder->payment_status);
        Mail::assertSent(function (UpdateStatusMail $updateStatusMail) use ($updatedOrder) {
            return $updateStatusMail->hasTo($updatedOrder->contact->email)
                && $updateStatusMail->hasSubject('Изменение статуса заказа')
                && $updateStatusMail->assertSeeInText("Заказ #{$updatedOrder->id} обновлен.")
                && $updateStatusMail->assertSeeInText($updatedOrder->statusTitle)
                && $updateStatusMail->assertSeeInText($updatedOrder->paymentStatusTitle)
                && $updateStatusMail->assertSeeInHtml('/personal');
        });
    }

    public function test_an_order_cannot_set_completed_status_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->patch($this->getUpdateStatusCompleteUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_set_completed_status_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->patch($this->getUpdateStatusCompleteUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_not_available_value_of_status_cannot_set_completed_status(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCompleteUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->status, $updatedOrder->status);
        $this->assertEquals($order->payment_status, $updatedOrder->payment_status);
    }

    public function test_an_order_with_invalid_type_of_id_cannot_set_completed_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCompleteUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_set_completed_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCompleteUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_can_reset_status_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusResetUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('created', $updatedOrder->status);
        $this->assertEquals('not_paid', $updatedOrder->payment_status);
        Mail::assertSent(function (UpdateStatusMail $updateStatusMail) use ($updatedOrder) {
            return $updateStatusMail->hasTo($updatedOrder->contact->email)
                && $updateStatusMail->hasSubject('Изменение статуса заказа')
                && $updateStatusMail->assertSeeInText("Заказ #{$updatedOrder->id} обновлен.")
                && $updateStatusMail->assertSeeInText($updatedOrder->statusTitle)
                && $updateStatusMail->assertSeeInText($updatedOrder->paymentStatusTitle)
                && $updateStatusMail->assertSeeInHtml('/personal');
        });
    }

    public function test_an_order_cannot_reset_status_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->patch($this->getUpdateStatusResetUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_reset_status_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->patch($this->getUpdateStatusResetUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_invalid_type_of_id_cannot_reset_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusResetUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_reset_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusResetUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_can_set_canceled_status_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCancelUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('canceled', $updatedOrder->status);
        $this->assertEquals('not_paid', $updatedOrder->payment_status);
        Mail::assertSent(function (UpdateStatusMail $updateStatusMail) use ($updatedOrder) {
            return $updateStatusMail->hasTo($updatedOrder->contact->email)
                && $updateStatusMail->hasSubject('Изменение статуса заказа')
                && $updateStatusMail->assertSeeInText("Заказ #{$updatedOrder->id} обновлен.")
                && $updateStatusMail->assertSeeInText($updatedOrder->statusTitle)
                && $updateStatusMail->assertSeeInText($updatedOrder->paymentStatusTitle)
                && $updateStatusMail->assertSeeInHtml('/personal');
        });
    }

    public function test_an_order_cannot_set_canceled_status_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->patch($this->getUpdateStatusCancelUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_set_canceled_status_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->patch($this->getUpdateStatusCancelUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_not_available_value_of_status_cannot_set_canceled_status(): void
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCancelUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->status, $updatedOrder->status);
        $this->assertEquals($order->payment_status, $updatedOrder->payment_status);
    }

    public function test_an_order_with_invalid_type_of_id_cannot_set_canceled_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCancelUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_set_canceled_status(): void
    {
        $response = $this->actingAsAdmin()->patch($this->getUpdateStatusCancelUri(10));
        $response->assertNotFound();
    }
}
