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

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_be_edited_by_admin(): void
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
        $response = $this->actingAsAdmin()->get($this->getEditUri($order->id));
        $response->assertOk();
        $response->assertViewIs('order.edit');
        $response->assertViewHas('order', $order);
        $response->assertSeeText('Редактировать заказ');
        $response->assertSeeHtml($this->getUpdateUri($order->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('shipping_id');
        $response->assertSeeHtml('payment_id');
        $response->assertSeeHtml('contact_address');
        $response->assertSeeHtml($order->shipping_id);
        $response->assertSeeHtml($order->payment_id);
        $response->assertSeeHtml(htmlspecialchars($order->contact->address));
    }

    public function test_an_order_cannot_be_edited_by_guest(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->get($this->getEditUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_cannot_be_edited_by_user(): void
    {
        User::factory()->create();
        Shipping::factory()->create();
        Payment::factory()->create();
        $order = Order::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($order->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_an_order_with_not_available_status_cannot_be_edited(): void
    {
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
        $response = $this->actingAsAdmin()->get($this->getEditUri($order->id));
        $response->assertRedirect($this->getShowUri($order->id));
    }

    public function test_an_order_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_an_order_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
