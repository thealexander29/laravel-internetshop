<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShippingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_is_model(): void
    {
        $shipping = Shipping::factory()->create();
        $this->assertInstanceOf(Shipping::class, $shipping);
    }

    public function test_a_shipping_has_orders(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        Order::factory(2)->create([
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $orders = Order::query()->where('shipping_id', $shipping->id)->get();
        $this->assertEquals($orders, $shipping->orders);
        $this->assertInstanceOf(Collection::class, $shipping->orders);
    }
}
