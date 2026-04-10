<?php

namespace Tests\Feature\API\Order;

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

    public function test_an_order_can_click_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'click']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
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
        $response = $this->actingAs($user)->patch($this->getUpdateStatusClickUri($order->id));
        $response->assertOk();
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals('sent_courier', $updatedOrder->status);
        Mail::assertSent(function (UpdateStatusMail $updateStatusMail) use ($updatedOrder) {
            return $updateStatusMail->hasTo($updatedOrder->contact->email)
                && $updateStatusMail->hasSubject('Изменение статуса заказа')
                && $updateStatusMail->assertSeeInText("Заказ #{$updatedOrder->id} обновлен.")
                && $updateStatusMail->assertSeeInText($updatedOrder->statusTitle)
                && $updateStatusMail->assertSeeInText($updatedOrder->paymentStatusTitle)
                && $updateStatusMail->assertSeeInHtml('/personal');
        });
    }

    public function test_an_order_cannot_click_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->withHeader('Accept', 'application/json')->patch(
            $this->getUpdateStatusClickUri($order->id)
        );
        $response->assertUnauthorized();
    }

    public function test_an_order_cannot_click_by_not_verified_user(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->patch(
            $this->getUpdateStatusClickUri($order->id)
        );
        $response->assertForbidden();
    }

    public function test_an_order_cannot_click_by_another_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($anotherUser)->patch($this->getUpdateStatusClickUri($order->id));
        $response->assertUnprocessable();
    }

    public function test_an_order_with_not_available_value_of_shipping_cannot_click(): void
    {
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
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
        $response = $this->actingAs($user)->patch($this->getUpdateStatusClickUri($order->id));
        $response->assertUnprocessable();
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->status, $updatedOrder->status);
    }

    public function test_an_order_with_not_available_value_of_status_cannot_click(): void
    {
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'click']);
        $payment = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'completed',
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
        $response = $this->actingAs($user)->patch($this->getUpdateStatusClickUri($order->id));
        $response->assertUnprocessable();
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->status, $updatedOrder->status);
    }

    public function test_an_order_with_invalid_type_of_id_cannot_click(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->patch($this->getUpdateStatusClickUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_click(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->patch($this->getUpdateStatusClickUri(10));
        $response->assertNotFound();
    }

    public function test_an_order_can_set_canceled_status_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        Mail::fake();
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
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
        $response = $this->actingAs($user)->patch($this->getUpdateStatusCancelUri($order->id));
        $response->assertOk();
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
        $response = $this->withHeader('Accept', 'application/json')->patch(
            $this->getUpdateStatusCancelUri($order->id)
        );
        $response->assertUnauthorized();
    }

    public function test_an_order_cannot_set_canceled_status_by_not_verified_user(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAs($user)->withHeader('Accept', 'application/json')->patch(
            $this->getUpdateStatusCancelUri($order->id)
        );
        $response->assertForbidden();
    }

    public function test_an_order_cannot_set_canceled_status_by_another_user(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($anotherUser)->patch($this->getUpdateStatusClickUri($order->id));
        $response->assertUnprocessable();
    }

    public function test_an_order_with_not_available_value_of_status_cannot_set_canceled_status(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'user_id'        => $user->id,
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
        $response = $this->actingAs($user)->patch($this->getUpdateStatusCancelUri($order->id));
        $response->assertUnprocessable();
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($order->status, $updatedOrder->status);
        $this->assertEquals($order->payment_status, $updatedOrder->payment_status);
    }

    public function test_an_order_with_invalid_type_of_id_cannot_set_canceled_status(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->patch($this->getUpdateStatusCancelUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_set_canceled_status(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->patch($this->getUpdateStatusCancelUri(10));
        $response->assertNotFound();
    }
}
