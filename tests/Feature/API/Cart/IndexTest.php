<?php

namespace Tests\Feature\API\Cart;

use App\Http\Resources\Payment\PaymentResource;
use App\Http\Resources\Shipping\ShippingResource;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_cart_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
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
        $baseService = new BaseService();
        $subTotal = max($product->old_price, $product->price);
        $discount = $product->old_price - $product->price;
        $total = $product->price;
        $jsonCart = [
            'cart'         => [
                [
                    'product' => [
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
                        'category'        => null,
                        'product_images'  => [],
                        'group_products'  => [],
                        'tags'            => [],
                        'reviews'         => [],
                        'count_reviews'   => 0,
                        'average_rating'  => $product->getAverageRating(),
                    ],
                    'quantity'        => 1,
                    'sub_total'       => $subTotal,
                    'discount'        => $discount,
                    'total'           => $total,
                    'print_sub_total' => $baseService->getPrintPrice($subTotal),
                    'print_discount'  => "-{$baseService->getPrintPrice($discount)}",
                    'print_total'     => $baseService->getPrintPrice($total),
                ],
            ],
            'shippings'    => [],
            'shipping'     => null,
            'payments'     => [],
            'payment'      => null,
            'need_address' => false,
            'totals'       => [
                'sub_total' => $subTotal,
                'discount'  => $discount,
                'delivery'  => 0,
                'total'     => $total,
            ],
            'print_totals' => [
                'sub_total' => $baseService->getPrintPrice($subTotal),
                'discount'  => $baseService->getPrintPrice($discount),
                'delivery'  => $baseService->getPrintPrice(0),
                'total'     => $baseService->getPrintPrice($total),
            ],
        ];
        $data = [
            'cart' => $cart,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonCart,
        ]);
    }

    public function test_a_cart_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product2 = Product::factory()->create([
            'price'     => 200,
            'old_price' => 2500,
            'count'     => 5,
            'active'    => true,
        ]);
        $product3 = Product::factory()->create([
            'price'     => 300,
            'old_price' => 300,
            'count'     => 5,
            'active'    => true,
        ]);
        $shippings = $this->makeShippings();
        $payments = $this->makePayments();
        $shipping = $shippings->where('code', 'pickup')->first();
        $payment = $payments->where('code', 'cod')->first();
        $cart = [
            ['id' => $product->id,  'qty' => 1],
            ['id' => $product2->id, 'qty' => 2],
            ['id' => $product3->id, 'qty' => 3],
        ];
        $data = [
            'cart'        => $cart,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
    }

    public function test_a_cart_index_with_empty_data_cannot_be_viewed(): void
    {
        $response = $this->postJson($this->getIndexUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
    }

    public function test_a_cart_index_with_empty_cart_cannot_be_viewed(): void
    {
        $data = [
            'cart' => [],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
    }

    public function test_a_cart_index_with_invalid_type_of_cart_cannot_be_viewed(): void
    {
        $data = [
            'cart' => 'test_cart',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'cart',
        ]);
    }

    public function test_a_cart_index_with_not_available_cart_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'cart' => ['test_cart'],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyCart(),
        ]);
    }

    public function test_a_cart_index_with_empty_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'cart' => [['id' => 10, 'qty' => 1]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyCart(),
        ]);
    }

    public function test_a_cart_index_with_empty_quantity_of_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['count' => 5, 'active' => false]);
        $data = [
            'cart' => [['id' => $product->id, 'qty' => 0]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyCart(),
        ]);
    }

    public function test_a_cart_index_with_not_active_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['count' => 5, 'active' => false]);
        $data = [
            'cart' => [['id' => $product->id, 'qty' => 1]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyCart(),
        ]);
    }

    public function test_a_cart_index_with_not_available_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['count' => 0, 'active' => true]);
        $data = [
            'cart' => [['id' => $product->id, 'qty' => 1]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyCart(),
        ]);
    }

    public function test_a_cart_index_with_not_enough_available_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['count' => 2, 'active' => true]);
        $data = [
            'cart' => [['id' => $product->id, 'qty' => 3]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['quantity' => 2]);
    }

    public function test_a_cart_index_with_enough_available_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['count' => 3, 'active' => true]);
        $data = [
            'cart' => [['id' => $product->id, 'qty' => 2]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['quantity' => 2]);
    }

    public function test_a_cart_index_with_invalid_type_of_shipping_id_cannot_be_viewed(): void
    {
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => 'test_shipping',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'shipping_id',
        ]);
    }

    public function test_a_cart_index_with_invalid_value_of_shipping_id_cannot_be_viewed(): void
    {
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => 10,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'shipping_id',
        ]);
    }

    public function test_a_cart_index_with_pickup_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['need_address' => false]);
        $response->assertJsonFragment(['delivery' => 0]);
    }

    public function test_a_cart_index_with_courier_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 200,
            'old_price' => 250,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeCourierShipping();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['need_address' => true]);
        $response->assertJsonFragment(['delivery' => 100]);
    }

    public function test_a_cart_index_with_courier_shipping_and_expensive_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 5000,
            'old_price' => 5000,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeCourierShipping();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['need_address' => true]);
        $response->assertJsonFragment(['delivery' => 0]);
    }

    public function test_a_cart_index_with_click_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['need_address' => true]);
        $response->assertJsonFragment(['delivery' => 100]);
    }

    public function test_a_cart_index_with_click_shipping_and_expensive_cart_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 5000,
            'old_price' => 5000,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['need_address' => true]);
        $response->assertJsonFragment(['delivery' => 250]);
    }

    public function test_a_cart_index_with_not_available_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = Shipping::factory()->create(['code' => 'test_shipping']);
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['need_address' => false]);
        $response->assertJsonFragment(['delivery' => 0]);
    }

    public function test_a_cart_index_with_not_valid_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $shipping = $this->makePickupShipping();
        $data = [
            'cart'        => [['id' => 10, 'qty' => 0]],
            'shipping_id' => $shipping->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['need_address' => false]);
        $response->assertJsonFragment(['delivery' => 0]);
    }

    public function test_a_cart_index_with_invalid_type_of_payment_id_cannot_be_viewed(): void
    {
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'       => [['id' => $product->id, 'qty' => 1]],
            'payment_id' => 'test_payment',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
    }

    public function test_a_cart_index_with_invalid_value_of_payment_id_cannot_be_viewed(): void
    {
        $product = Product::factory()->create(['active' => true]);
        $data = [
            'cart'       => [['id' => $product->id, 'qty' => 1]],
            'payment_id' => 10,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'payment_id',
        ]);
    }

    public function test_a_cart_index_with_cod_payment_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['payment' => $payment->id]);
    }

    public function test_a_cart_index_with_not_valid_cod_payment_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makeClickShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['payment' => null]);
    }

    public function test_a_cart_index_with_balance_payment_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeBalancePayment();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['payment' => $payment->id]);
    }

    public function test_a_cart_index_with_not_available_payment_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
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
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => $shipping->id]);
        $response->assertJsonFragment(['payment' => null]);
    }

    public function test_a_cart_index_with_not_valid_payment_and_empty_cart_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'        => [['id' => 10, 'qty' => 0]],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['payment' => null]);
    }

    public function test_a_cart_index_with_not_valid_payment_and_empty_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $data = [
            'cart'       => [['id' => $product->id, 'qty' => 1]],
            'payment_id' => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['payment' => null]);
    }

    public function test_a_cart_index_with_not_valid_payment_and_not_available_shipping_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = Shipping::factory()->create(['code' => 'test_shipping']);
        $payment = $this->makeCodPayment();
        $data = [
            'cart'        => [['id' => $product->id, 'qty' => 1]],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonCart($data),
        ]);
        $response->assertJsonFragment(['shipping' => null]);
        $response->assertJsonFragment(['payment' => null]);
    }

    public function test_a_cart_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product2 = Product::factory()->create([
            'price'     => 200,
            'old_price' => 2500,
            'count'     => 5,
            'active'    => true,
        ]);
        $shippings = $this->makeShippings();
        $payments = $this->makePayments();
        $shipping = $shippings->where('code', 'pickup')->first();
        $payment = $payments->where('code', 'cod')->first();
        $cart = [
            ['id' => $product->id,  'qty' => 1],
            ['id' => $product2->id, 'qty' => 2],
        ];
        $data = [
            'cart'        => $cart,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $productShowByIdCacheKey = $this->getProductShowByIdCacheKey($product->id);
        $product2ShowByIdCacheKey = $this->getProductShowByIdCacheKey($product2->id);
        $shippingIndexCacheKey = $this->getShippingIndexCacheKey();
        $shippingShowCacheKey = $this->getShippingShowCacheKey($shipping->id);
        $paymentIndexCacheKey = $this->getPaymentIndexCacheKey();
        $paymentShowCacheKey = $this->getPaymentShowCacheKey($payment->id);
        $this->assertEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->assertEmpty(Cache::get($shippingIndexCacheKey));
        $this->assertEmpty(Cache::get($shippingShowCacheKey));
        $this->assertEmpty(Cache::get($paymentIndexCacheKey));
        $this->assertEmpty(Cache::get($paymentShowCacheKey));
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertNotEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->assertNotEmpty(Cache::get($shippingIndexCacheKey));
        $this->assertNotEmpty(Cache::get($shippingShowCacheKey));
        $this->assertNotEmpty(Cache::get($paymentIndexCacheKey));
        $this->assertNotEmpty(Cache::get($paymentShowCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->assertEmpty(Cache::get($shippingIndexCacheKey));
        $this->assertEmpty(Cache::get($shippingShowCacheKey));
        $this->assertEmpty(Cache::get($paymentIndexCacheKey));
        $this->assertEmpty(Cache::get($paymentShowCacheKey));
    }
}
