<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use App\Services\Product\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class OrderProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_product_is_model(): void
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
        $product = Product::factory()->create();
        $orderProduct = OrderProduct::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);
        $this->assertInstanceOf(OrderProduct::class, $orderProduct);
    }

    public function test_an_order_product_can_get_product_service(): void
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
        $product = Product::factory()->create();
        $orderProduct = OrderProduct::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);
        $productService = $orderProduct->getProductService();
        $this->assertInstanceOf(ProductService::class, $productService);
    }

    public function test_an_order_product_can_get_empty_product_service(): void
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
        $product = Product::factory()->create();
        $orderProduct = OrderProduct::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);
        $emptyProductService = $orderProduct->getEmptyProductService();
        $this->assertInstanceOf(ProductService::class, $emptyProductService);
    }

    public function test_an_order_product_can_get_product(): void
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
        $createdProduct = Product::factory()->create(['active' => true]);
        $product = Product::find($createdProduct->id);
        $orderProduct = OrderProduct::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);
        $this->assertEquals($product, $orderProduct->getProduct());
        $this->assertInstanceOf(Product::class, $orderProduct->getProduct());
    }

    public function test_an_order_product_can_get_image_url_attribute(): void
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
        $createdProduct = Product::factory()->create();
        $createdProduct2 = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $product2 = Product::find($createdProduct2->id);
        $orderProduct = OrderProduct::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);
        $orderProduct2 = OrderProduct::factory()->create([
            'order_id'      => $order->id,
            'product_id'    => $product2->id,
            'preview_image' => null,
        ]);
        $this->assertEquals(url("storage/{$orderProduct->preview_image}"), $orderProduct->imageUrl);
        $this->assertEquals(url('assets/images/no_image.jpg'), $orderProduct2->imageUrl);
    }

    public function test_an_order_product_can_get_show_url_attribute(): void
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
        $product = Product::factory()->create(['active' => true]);
        $orderProduct = OrderProduct::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);
        $this->assertEquals(
            config('app.url') . "/product/{$product->sku}",
            $orderProduct->showUrl
        );
    }
}
