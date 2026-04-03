<?php

namespace Tests\Feature\API\Order;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_index_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $order = $this->makeOrder([
            'cart'     => [['id' => $product->id, 'qty' => 1]],
            'user'     => $user,
            'shipping' => $shipping,
            'payment'  => $payment,
        ]);
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertOk();
        $orderProduct = $order->products->first();
        $jsonOrderProduct = [
            'product'   => [
                'id'              => $product->id,
                'title'           => $product->title,
                'description'     => $product->description,
                'content'         => $product->content,
                'sku'             => $product->sku,
                'image_url'       => $product->imageUrl,
                'price'           => $product->price,
                'print_price'     => $product->printPrice,
                'old_price'       => $product->old_price,
                'print_old_price' => $product->printOldPrice,
                'count'           => $product->count,
                'new'             => $product->new,
                'hit'             => $product->hit,
                'sale'            => $product->sale,
                'print_sale'      => $product->printSale,
                'active'          => $product->active,
            ],
            'title'     => $orderProduct->title,
            'sku'       => $orderProduct->sku,
            'image_url' => $orderProduct->imageUrl,
            'price'     => $orderProduct->price,
            'old_price' => $orderProduct->old_price,
            'quantity'  => $orderProduct->quantity,
            'sub_total' => $orderProduct->sub_total,
            'discount'  => $orderProduct->discount,
            'total'     => $orderProduct->total,
        ];
        $response->assertExactJson([
            'data' => [
                [
                    'id'             => $order->id,
                    'user_id'        => $order->user_id,
                    'shipping_title' => $order->shippingTitle,
                    'payment_title'  => $order->paymentTitle,
                    'order_status'   => $order->statusTitle,
                    'payment_status' => $order->paymentStatusTitle,
                    'sub_total'      => $order->sub_total,
                    'discount'       => $order->discount,
                    'delivery'       => $order->delivery,
                    'total'          => $order->total,
                    'products'       => [$jsonOrderProduct],
                    'can_click'      => $order->canUserClick,
                    'can_cancel'     => $order->canUserCancel,
                    'can_pay'        => $order->canUserPay,
                    'date_added'     => date('d.m.Y H:i', strtotime($order->created_at)),
                ],
            ],
        ]);
    }

    public function test_an_order_index_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $this->makeOrder([
            'cart'     => [['id' => $product->id, 'qty' => 1]],
            'user'     => $user,
            'shipping' => $shipping,
            'payment'  => $payment,
        ]);
        $response = $this->getJson($this->getIndexUri());
        $response->assertUnauthorized();
    }

    public function test_an_order_index_cannot_be_viewed_by_not_verified_user(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $this->makeOrder([
            'cart'     => [['id' => $product->id, 'qty' => 1]],
            'user'     => $user,
            'shipping' => $shipping,
            'payment'  => $payment,
        ]);
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_an_order_index_with_empty_orders_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_an_order_index_with_empty_orders_for_auth_user_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $this->makeOrder([
            'cart'     => [['id' => $product->id, 'qty' => 1]],
            'user'     => $anotherUser,
            'shipping' => $shipping,
            'payment'  => $payment,
        ]);
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_an_order_index_with_different_orders_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $createdProduct1 = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $createdProduct2 = Product::factory()->create([
            'price'     => 200,
            'old_price' => 250,
            'count'     => 5,
            'active'    => true,
        ]);
        $createdProduct3 = Product::factory()->create([
            'price'     => 300,
            'old_price' => 300,
            'count'     => 5,
            'active'    => true,
        ]);
        $product1 = Product::find($createdProduct1->id);
        $product2 = Product::find($createdProduct2->id);
        $product3 = Product::find($createdProduct3->id);
        $cartItem1 = ['id' => $product1->id, 'qty' => 1];
        $cartItem2 = ['id' => $product2->id, 'qty' => 2];
        $cartItem3 = ['id' => $product3->id, 'qty' => 3];
        $shippingPickup = $this->makePickupShipping();
        $shippingCourier = $this->makeCourierShipping();
        $shippingClick = $this->makeClickShipping();
        $paymentCod = $this->makeCodPayment();
        $paymentBalance = $this->makeBalancePayment();
        $this->makeOrders([
            'cart'     => [$cartItem1],
            'user'     => $user,
            'shipping' => $shippingPickup,
            'payment'  => $paymentCod,
        ], 2);
        $this->makeOrder([
            'cart'     => [$cartItem3],
            'user'     => $anotherUser,
            'shipping' => $shippingPickup,
            'payment'  => $paymentCod,
        ]);
        $this->makeOrders([
            'cart'     => [$cartItem2, $cartItem3],
            'user'     => $user,
            'shipping' => $shippingCourier,
            'payment'  => $paymentBalance,
        ], 2);
        $this->makeOrder([
            'cart'     => [$cartItem1, $cartItem2, $cartItem3],
            'user'     => $user,
            'shipping' => $shippingClick,
            'payment'  => $paymentBalance,
        ]);
        $orders = Order::query()
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
    }

    public function test_an_order_index_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $this->makeOrders([
            'cart'     => [['id' => $product->id, 'qty' => 1]],
            'user'     => $user,
            'shipping' => $shipping,
            'payment'  => $payment,
        ], 3);
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['id' => 3],
                ['id' => 2],
                ['id' => 1],
            ],
        ]);
    }

    public function test_an_order_index_with_status_is_in_process_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'in_process',
            'payment_status' => 'not_paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => false]);
        $response->assertJsonFragment(['can_cancel' => true]);
        $response->assertJsonFragment(['can_pay' => false]);
    }

    public function test_an_order_index_with_status_is_completed_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'completed',
            'payment_status' => 'paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => false]);
        $response->assertJsonFragment(['can_cancel' => false]);
        $response->assertJsonFragment(['can_pay' => false]);
    }

    public function test_an_order_index_with_status_is_canceled_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'canceled',
            'payment_status' => 'not_paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => false]);
        $response->assertJsonFragment(['can_cancel' => false]);
        $response->assertJsonFragment(['can_pay' => false]);
    }

    public function test_an_order_index_with_shipping_is_click_and_status_is_ready_to_issue_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makeClickShipping();
        $payment = $this->makeBalancePayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'ready_to_issue',
            'payment_status' => 'paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => true]);
        $response->assertJsonFragment(['can_cancel' => true]);
        $response->assertJsonFragment(['can_pay' => false]);
    }

    public function test_an_order_index_with_shipping_is_pickup_and_status_is_ready_to_issue_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeBalancePayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'ready_to_issue',
            'payment_status' => 'paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => false]);
        $response->assertJsonFragment(['can_cancel' => true]);
        $response->assertJsonFragment(['can_pay' => false]);
    }

    public function test_an_order_index_with_payment_is_balance_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['balance' => 1000]);
        $createdProduct = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeBalancePayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => false]);
        $response->assertJsonFragment(['can_cancel' => true]);
        $response->assertJsonFragment(['can_pay' => true]);
    }

    public function test_an_order_index_with_payment_is_balance_and_total_is_expensive_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['balance' => 1000]);
        $createdProduct = Product::factory()->create([
            'price'     => 2000,
            'old_price' => 2000,
            'count'     => 5,
            'active'    => true,
        ]);
        $product = Product::find($createdProduct->id);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeBalancePayment();
        $orders = $this->makeOrders([
            'cart'           => [['id' => $product->id, 'qty' => 1]],
            'user'           => $user,
            'shipping'       => $shipping,
            'payment'        => $payment,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonOrders($orders),
        ]);
        $response->assertJsonFragment(['can_click' => false]);
        $response->assertJsonFragment(['can_cancel' => true]);
        $response->assertJsonFragment(['can_pay' => false]);
    }

    public function test_an_order_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product2 = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $this->makeOrders([
            'cart'     => [
                ['id' => $product->id,  'qty' => 1],
                ['id' => $product2->id, 'qty' => 2],
            ],
            'user'     => $user,
            'shipping' => $shipping,
            'payment'  => $payment,
        ]);
        $productShowByIdCacheKey = $this->getProductShowByIdCacheKey($product->id);
        $product2ShowByIdCacheKey = $this->getProductShowByIdCacheKey($product2->id);
        $shippingShowCacheKey = $this->getShippingShowCacheKey($shipping->id);
        $paymentShowCacheKey = $this->getPaymentShowCacheKey($payment->id);
        $this->assertEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->assertEmpty(Cache::get($shippingShowCacheKey));
        $this->assertEmpty(Cache::get($paymentShowCacheKey));
        $response = $this->actingAs($user)->getJson($this->getIndexUri());
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertNotEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->assertNotEmpty(Cache::get($shippingShowCacheKey));
        $this->assertNotEmpty(Cache::get($paymentShowCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->assertEmpty(Cache::get($shippingShowCacheKey));
        $this->assertEmpty(Cache::get($paymentShowCacheKey));
    }
}
