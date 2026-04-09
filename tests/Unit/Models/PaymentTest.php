<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_is_model(): void
    {
        $payment = Payment::factory()->create();
        $this->assertInstanceOf(Payment::class, $payment);
    }

    public function test_a_payment_has_orders(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        Order::factory(2)->create([
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $orders = Order::query()->where('payment_id', $payment->id)->get();
        $this->assertEquals($orders, $payment->orders);
        $this->assertInstanceOf(Collection::class, $payment->orders);
    }
}
