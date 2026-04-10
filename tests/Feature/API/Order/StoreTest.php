<?php

namespace Tests\Feature\API\Order;

use App\Jobs\Order\StoreJob;
use App\Mail\Order\StoreMail;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_be_stored_by_auth_user(): void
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
        $cart = [
            ['id' => $product->id, 'qty' => 1],
        ];
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $quantity = 1;
        $subTotal = max($product->old_price, $product->price);
        $discount = $product->old_price - $product->price;
        $total = $product->price;
        $data = [
            'cart'          => $cart,
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $this->assertEquals($data['contact_name'], $order->contact->name);
        $this->assertEquals($data['contact_email'], $order->contact->email);
        $this->assertEquals([$product->id], $order->products->pluck('product_id')->toArray());
        $this->assertEquals([$product->title], $order->products->pluck('title')->toArray());
        $this->assertEquals([$product->sku], $order->products->pluck('sku')->toArray());
        $this->assertEquals([$product->preview_image], $order->products->pluck('preview_image')->toArray());
        $this->assertEquals([$product->price], $order->products->pluck('price')->toArray());
        $this->assertEquals([$product->old_price], $order->products->pluck('old_price')->toArray());
        $this->assertEquals([$quantity], $order->products->pluck('quantity')->toArray());
        $this->assertEquals([$subTotal], $order->products->pluck('sub_total')->toArray());
        $this->assertEquals([$discount], $order->products->pluck('discount')->toArray());
        $this->assertEquals([$total], $order->products->pluck('total')->toArray());
        $this->assertEquals($shipping->title, $order->shipping->title);
        $this->assertEquals($payment->title, $order->payment->title);
        $this->assertEquals($subTotal, $order->sub_total);
        $this->assertEquals($discount, $order->discount);
        $this->assertEquals(0, $order->delivery);
        $this->assertEquals($total, $order->total);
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
        ]);
    }

    public function test_an_order_can_be_stored_by_guest(): void
    {
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $cart = [
            ['id' => $product->id, 'qty' => 1],
        ];
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => $cart,
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnauthorized();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_can_be_stored_by_not_verified_user(): void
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
        $cart = [
            ['id' => $product->id, 'qty' => 1],
        ];
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => $cart,
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product1 = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product2 = Product::factory()->create([
            'price'     => 200,
            'old_price' => 250,
            'count'     => 5,
            'active'    => true,
        ]);
        $product3 = Product::factory()->create([
            'price'     => 300,
            'old_price' => 300,
            'count'     => 5,
            'active'    => true,
        ]);
        $products = Product::query()
            ->whereIn('id', [$product1->id, $product2->id, $product3->id])
            ->orderBy('id')
            ->get();
        $cart = [
            ['id' => $product1->id, 'qty' => 1],
            ['id' => $product2->id, 'qty' => 2],
            ['id' => $product3->id, 'qty' => 3],
        ];
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'               => $cart,
            'shipping_id'        => $shipping->id,
            'payment_id'         => $payment->id,
            'contact_name'       => 'Test contact name',
            'contact_surname'    => 'Test contact surname',
            'contact_patronymic' => 'Test contact patronymic',
            'contact_email'      => 'test_contact_email@test.ru',
            'contact_address'    => 'Test contact address',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $this->assertEquals($data['contact_name'], $order->contact->name);
        $this->assertEquals($data['contact_surname'], $order->contact->surname);
        $this->assertEquals($data['contact_patronymic'], $order->contact->patronymic);
        $this->assertEquals($data['contact_email'], $order->contact->email);
        $this->assertEquals($data['contact_address'], $order->contact->address);
        $this->assertEquals($products->pluck('id')->toArray(), $order->products->pluck('product_id')->toArray());
        $this->assertEquals($products->pluck('title')->toArray(), $order->products->pluck('title')->toArray());
        $this->assertEquals($products->pluck('sku')->toArray(), $order->products->pluck('sku')->toArray());
        $this->assertEquals(
            $products->pluck('preview_image')->toArray(),
            $order->products->pluck('preview_image')->toArray()
        );
        $this->assertEquals($products->pluck('price')->toArray(), $order->products->pluck('price')->toArray());
        $this->assertEquals(
            $products->pluck('old_price')->toArray(),
            $order->products->pluck('old_price')->toArray()
        );
        $this->assertEquals([1, 2, 3], $order->products->pluck('quantity')->toArray());
        $this->assertEquals([120, 500, 900], $order->products->pluck('sub_total')->toArray());
        $this->assertEquals([20, 100, 0], $order->products->pluck('discount')->toArray());
        $this->assertEquals([100, 400, 900], $order->products->pluck('total')->toArray());
        $this->assertEquals($shipping->title, $order->shipping->title);
        $this->assertEquals($payment->title, $order->payment->title);
        $this->assertEquals(1520, $order->sub_total);
        $this->assertEquals(120, $order->discount);
        $this->assertEquals(0, $order->delivery);
        $this->assertEquals(1400, $order->total);
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
    }

    public function test_an_order_with_empty_data_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson($this->getStoreUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
            'shipping_id',
            'payment_id',
            'contact_name',
            'contact_email',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_cart_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart' => [],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_cart_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart' => 'test_cart',
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_not_available_cart_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => ['test_cart'],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_cart_item_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => 10, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_quantity_of_cart_item_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['count' => 5, 'active' => false]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 0]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_not_active_cart_item_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['count' => 5, 'active' => false]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_not_available_cart_item_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['count' => 0, 'active' => true]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_not_enough_available_cart_item_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['count' => 2, 'active' => true]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 3]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['quantity' => 2]);
    }

    public function test_an_order_with_enough_available_cart_item_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['count' => 3, 'active' => true]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 2]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['quantity' => 2]);
    }

    public function test_an_order_with_empty_shipping_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => '',
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'shipping_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_shipping_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => 'test_shipping',
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'shipping_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_shipping_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $payment = $this->makeCodPayment();
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => 10,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'shipping_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_shipping_is_pickup_can_be_stored(): void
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
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['shipping_title' => $shipping->title]);
        $response->assertJsonFragment(['delivery' => 0]);
        $response->assertJsonFragment(['total' => 100]);
    }

    public function test_an_order_with_shipping_is_courier_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 200,
            'old_price' => 250,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeCourierShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
            'contact_address' => 'Test contact address',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['shipping_title' => $shipping->title]);
        $response->assertJsonFragment(['delivery' => 100]);
        $response->assertJsonFragment(['total' => 300]);
    }

    public function test_an_order_with_shipping_is_courier_and_expensive_cart_item_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 5000,
            'old_price' => 5000,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeCourierShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
            'contact_address' => 'Test contact address',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['shipping_title' => $shipping->title]);
        $response->assertJsonFragment(['delivery' => 0]);
        $response->assertJsonFragment(['total' => 5000]);
    }

    public function test_an_order_with_shipping_is_click_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $payment = $this->makeBalancePayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
            'contact_address' => 'Test contact address',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['shipping_title' => $shipping->title]);
        $response->assertJsonFragment(['delivery' => 100]);
        $response->assertJsonFragment(['total' => 200]);
    }

    public function test_an_order_with_shipping_is_click_and_expensive_cart_item_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 5000,
            'old_price' => 5000,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $payment = $this->makeBalancePayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
            'contact_address' => 'Test contact address',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['shipping_title' => $shipping->title]);
        $response->assertJsonFragment(['delivery' => 250]);
        $response->assertJsonFragment(['total' => 5250]);
    }

    public function test_an_order_with_not_available_shipping_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = Shipping::factory()->create(['code' => 'test_shipping']);
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'shipping_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_payment_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => '',
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_payment_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => 'test_payment',
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_payment_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => 10,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_payment_is_cod_can_be_stored(): void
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
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['payment_title' => $payment->title]);
        $response->assertJsonFragment(['total' => 100]);
    }

    public function test_an_order_with_not_valid_payment_is_cod_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
            'contact_address' => 'Test contact address',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_payment_is_balance_can_be_stored(): void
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
        $payment = $this->makeBalancePayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonOrder($order),
        ]);
        $response->assertJsonFragment(['payment_title' => $payment->title]);
        $response->assertJsonFragment(['total' => 100]);
    }

    public function test_an_order_with_not_available_payment_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = Payment::factory()->create(['code' => 'test_payment']);
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_name_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => '',
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_name',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_name_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 123,
            'contact_email' => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_name',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_surname_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_surname' => 123,
            'contact_email'   => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_surname',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_patronymic_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'               => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'        => $shipping->id,
            'payment_id'         => $payment->id,
            'contact_name'       => 'Test contact name',
            'contact_patronymic' => 123,
            'contact_email'      => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_patronymic',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_email_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => '',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_email',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_email_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 123,
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_email',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_value_of_contact_email_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => 'test_contact_email',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_email',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_address_and_shipping_is_courier_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 200,
            'old_price' => 250,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeCourierShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_address',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_empty_contact_address_and_shipping_is_click_cannot_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $payment = $this->makeBalancePayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_address',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_with_invalid_type_of_contact_address_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'            => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'     => $shipping->id,
            'payment_id'      => $payment->id,
            'contact_name'    => 'Test contact name',
            'contact_email'   => 'test_contact_email@test.ru',
            'contact_address' => 123,
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'contact_address',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_an_order_store_mail_can_be_sent(): void
    {
        $this->withoutExceptionHandling();
        Queue::fake();
        Mail::fake();
        Queue::assertNothingPushed();
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $contactEmail = 'test_contact_email@test.ru';
        $data = [
            'cart'          => [['id' => $product->id, 'qty' => 1]],
            'shipping_id'   => $shipping->id,
            'payment_id'    => $payment->id,
            'contact_name'  => 'Test contact name',
            'contact_email' => $contactEmail,
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $order = Order::query()->first();
        Queue::assertPushed(StoreJob::class, 1);
        app()->call([new StoreJob($order, $contactEmail), 'handle']);
        Mail::assertSent(function (StoreMail $storeMail) use ($contactEmail, $order) {
            return $storeMail->hasTo($contactEmail)
                && $storeMail->hasSubject('Оформление заказа')
                && $storeMail->assertSeeInText("Заказ #{$order->id} успешно оформлен!")
                && $storeMail->assertSeeInHtml('/personal');
        });
    }
}
