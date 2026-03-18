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

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shippingBefore = Shipping::factory()->create(['code' => 'courier']);
        $shippingAfter = Shipping::factory()->create(['code' => 'pickup']);
        $paymentBefore = Payment::factory()->create(['code' => 'cod']);
        $paymentAfter = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingBefore->id,
            'payment_id'     => $paymentBefore->id,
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
        $data = [
            'shipping_id' => $shippingAfter->id,
            'payment_id'  => $paymentAfter->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($data['shipping_id'], $updatedOrder->shipping_id);
        $this->assertEquals($data['payment_id'], $updatedOrder->payment_id);
    }

    public function test_an_order_cannot_be_updated_by_guest(): void
    {
        User::factory()->create();
        $shippingBefore = Shipping::factory()->create(['code' => 'courier']);
        $shippingAfter = Shipping::factory()->create(['code' => 'pickup']);
        $paymentBefore = Payment::factory()->create(['code' => 'cod']);
        $paymentAfter = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingBefore->id,
            'payment_id'     => $paymentBefore->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $data = [
            'shipping_id' => $shippingAfter->id,
            'payment_id'  => $paymentAfter->id,
        ];
        $response = $this->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_be_updated_by_user(): void
    {
        User::factory()->create();
        $shippingBefore = Shipping::factory()->create(['code' => 'courier']);
        $shippingAfter = Shipping::factory()->create(['code' => 'pickup']);
        $paymentBefore = Payment::factory()->create(['code' => 'cod']);
        $paymentAfter = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingBefore->id,
            'payment_id'     => $paymentBefore->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $data = [
            'shipping_id' => $shippingAfter->id,
            'payment_id'  => $paymentAfter->id,
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shippingBefore = Shipping::factory()->create(['code' => 'pickup']);
        $shippingAfter = Shipping::factory()->create(['code' => 'courier']);
        $paymentBefore = Payment::factory()->create(['code' => 'cod']);
        $paymentAfter = Payment::factory()->create(['code' => 'balance']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingBefore->id,
            'payment_id'     => $paymentBefore->id,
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
        $data = [
            'shipping_id'     => $shippingAfter->id,
            'payment_id'      => $paymentAfter->id,
            'contact_address' => 'Test contact address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEquals($data['shipping_id'], $updatedOrder->shipping_id);
        $this->assertEquals($data['payment_id'], $updatedOrder->payment_id);
        $this->assertEquals($data['contact_address'], $updatedOrder->contact->address);
    }

    public function test_an_order_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $shippingBefore = Shipping::factory()->create(['code' => 'courier']);
        $shippingAfter = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingBefore->id,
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
            'order_id' => $order->id,
            'address'  => 'Test contact address',
        ]);
        $this->assertNotEmpty($order->contact->address);
        $data = [
            'shipping_id'     => $shippingAfter->id,
            'payment_id'      => $order->payment->id,
            'contact_address' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirect($this->getShowUri($order->id));
        $updatedOrder = Order::query()->find($order->id);
        $this->assertEquals($order->id, $updatedOrder->id);
        $this->assertEmpty($updatedOrder->contact->address);
    }

    public function test_an_order_with_empty_data_cannot_be_updated(): void
    {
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id));
        $response->assertRedirectBackWithErrors(['shipping_id', 'payment_id']);
        $response->assertInvalid('shipping_id');
        $response->assertInvalid('payment_id');
    }

    public function test_an_order_with_empty_shipping_id_cannot_be_updated(): void
    {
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
        $data = [
            'shipping_id' => '',
            'payment_id'  => $order->payment->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('shipping_id');
        $response->assertInvalid('shipping_id');
    }

    public function test_an_order_with_invalid_type_of_shipping_id_cannot_be_updated(): void
    {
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
        $data = [
            'shipping_id' => 'test_shipping_id',
            'payment_id'  => $order->payment->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('shipping_id');
        $response->assertInvalid('shipping_id');
    }

    public function test_an_order_with_invalid_value_of_shipping_id_cannot_be_updated(): void
    {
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
        $data = [
            'shipping_id' => 10,
            'payment_id'  => $order->payment->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('shipping_id');
        $response->assertInvalid('shipping_id');
    }

    public function test_an_order_with_empty_payment_id_cannot_be_updated(): void
    {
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
        $data = [
            'shipping_id' => $order->shipping->id,
            'payment_id'  => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('payment_id');
        $response->assertInvalid('payment_id');
    }

    public function test_an_order_with_invalid_type_of_payment_id_cannot_be_updated(): void
    {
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
        $data = [
            'shipping_id' => $order->shipping->id,
            'payment_id'  => 'test_payment_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('payment_id');
        $response->assertInvalid('payment_id');
    }

    public function test_an_order_with_invalid_value_of_payment_id_cannot_be_updated(): void
    {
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
        $data = [
            'shipping_id' => $order->shipping->id,
            'payment_id'  => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('payment_id');
        $response->assertInvalid('payment_id');
    }

    public function test_an_order_with_not_available_value_of_payment_id_cannot_be_updated(): void
    {
        User::factory()->create();
        $shippingBefore = Shipping::factory()->create(['code' => 'courier']);
        $shippingAfter = Shipping::factory()->create(['code' => 'click']);
        $paymentBefore = Payment::factory()->create(['code' => 'balance']);
        $paymentAfter = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingBefore->id,
            'payment_id'     => $paymentBefore->id,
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
        $data = [
            'shipping_id'     => $shippingAfter->id,
            'payment_id'      => $paymentAfter->id,
            'contact_address' => $order->contact->address,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('payment_id');
        $response->assertInvalid('payment_id');
    }

    public function test_an_order_with_invalid_type_of_contact_address_cannot_be_updated(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'courier']);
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
        $data = [
            'shipping_id'     => $order->shipping->id,
            'payment_id'      => $order->payment->id,
            'contact_address' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('contact_address');
        $response->assertInvalid('contact_address');
    }

    public function test_an_order_with_empty_required_contact_address_cannot_be_updated(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'courier']);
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
        $data = [
            'shipping_id'     => $order->shipping->id,
            'payment_id'      => $order->payment->id,
            'contact_address' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($order->id), $data);
        $response->assertRedirectBackWithErrors('contact_address');
        $response->assertInvalid('contact_address');
    }

    public function test_an_order_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test order',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test order',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
