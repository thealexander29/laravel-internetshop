<?php

namespace Tests\Unit\Models;

use App\Http\Filters\OrderFilter;
use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use App\Services\Order\OrderStatusService;
use App\Services\Order\PaymentStatusService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Shipping\AbstractShippingService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_is_model(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $this->assertInstanceOf(Order::class, $order);
    }

    public function test_an_order_can_get_order_service(): void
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
        $orderService = $order->getOrderService();
        $this->assertInstanceOf(OrderService::class, $orderService);
    }

    public function test_an_order_can_get_cart_service(): void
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
        $cartService = $order->getCartService();
        $this->assertInstanceOf(CartService::class, $cartService);
    }

    public function test_an_order_can_get_shipping_service(): void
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
        $shippingService = $order->getShippingService();
        $this->assertInstanceOf(AbstractShippingService::class, $shippingService);
    }

    public function test_an_order_can_get_payment_service(): void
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
        $paymentService = $order->getPaymentService();
        $this->assertInstanceOf(AbstractPaymentService::class, $paymentService);
    }

    public function test_an_order_can_get_order_status_service(): void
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
        $orderStatusService = $order->getOrderStatusService();
        $this->assertInstanceOf(OrderStatusService::class, $orderStatusService);
    }

    public function test_an_order_can_get_payment_status_service(): void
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
        $paymentStatusService = $order->getPaymentStatusService();
        $this->assertInstanceOf(PaymentStatusService::class, $paymentStatusService);
    }

    public function test_a_model_order_can_get_filter(): void
    {
        $orderFilter = Order::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(OrderFilter::class, $orderFilter);
    }

    public function test_a_model_order_can_get_shippings(): void
    {
        $this->assertEquals(Config::get('shipping'), Order::getShippings());
    }

    public function test_a_model_order_can_get_payments(): void
    {
        $this->assertEquals(Config::get('payment'), Order::getPayments());
    }

    public function test_a_model_order_can_get_statuses(): void
    {
        $configStatuses = Config::get('order_status')['statuses'] ?? [];
        $statuses = Order::getStatuses();
        $this->assertEquals(array_keys($configStatuses), array_keys($statuses));
        $this->assertEquals(array_column($configStatuses, 'title'), array_values($statuses));
    }

    public function test_a_model_order_can_get_payment_statuses(): void
    {
        $configPaymentStatuses = Config::get('payment_status')['statuses'] ?? [];
        $paymentStatuses = Order::getPaymentStatuses();
        $this->assertEquals(array_keys($configPaymentStatuses), array_keys($paymentStatuses));
        $this->assertEquals(array_column($configPaymentStatuses, 'title'), array_values($paymentStatuses));
    }

    public function test_an_order_has_user(): void
    {
        $createdUser = User::factory()->create();
        $user = User::find($createdUser->id);
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'user_id'     => $user->id,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $this->assertEquals($user, $order->user);
        $this->assertInstanceOf(User::class, $order->user);
    }

    public function test_an_order_has_shipping(): void
    {
        $user = User::factory()->create();
        $createdShipping = Shipping::factory()->create(['code' => 'pickup']);
        $shipping = Shipping::find($createdShipping->id);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'user_id'     => $user->id,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $this->assertEquals($shipping, $order->shipping);
        $this->assertInstanceOf(Shipping::class, $order->shipping);
    }

    public function test_an_order_has_payment(): void
    {
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $createdPayment = Payment::factory()->create(['code' => 'cod']);
        $payment = Payment::find($createdPayment->id);
        $order = Order::factory()->create([
            'user_id'     => $user->id,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $this->assertEquals($payment, $order->payment);
        $this->assertInstanceOf(Payment::class, $order->payment);
    }

    public function test_an_order_has_products(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        Product::factory()->count(2)->create();
        $products = Product::all();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        $orderProducts = OrderProduct::query()->where('order_id', $order->id)->get();
        $this->assertEquals($orderProducts, $order->products);
        $this->assertInstanceOf(Collection::class, $order->products);
    }

    public function test_an_order_has_contact(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $products = Product::factory()->count(2)->create();
        $productIds = $products->pluck('id')->toArray();
        foreach ($productIds as $productId) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $productId,
            ]);
        }
        $createdOrderContact = OrderContact::factory()->create(['order_id' => $order->id]);
        $orderContact = OrderContact::find($createdOrderContact->id);
        $this->assertEquals($orderContact, $order->contact);
        $this->assertInstanceOf(OrderContact::class, $order->contact);
    }

    public function test_an_order_can_get_cart_attribute(): void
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
        $cart = [];
        $orderProducts = OrderProduct::query()->where('order_id', $order->id)->get();
        foreach ($orderProducts as $orderProduct) {
            $cart[] = [
                'id'  => $orderProduct->product_id,
                'qty' => $orderProduct->quantity,
            ];
        }
        $this->assertEquals($cart, $order->cart);
    }

    public function test_an_order_can_check_is_auth_user_attribute(): void
    {
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'user_id'     => $user->id,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $this->assertFalse($order->isAuthUser());
    }

    public function test_an_order_can_get_shipping(): void
    {
        User::factory()->create();
        $createdShipping = Shipping::factory()->create(['code' => 'pickup']);
        $shipping = Shipping::find($createdShipping->id);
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
        $this->assertEquals($shipping, $order->getShipping());
        $this->assertInstanceOf(Shipping::class, $order->getShipping());
    }

    public function test_an_order_can_get_shipping_title_attribute(): void
    {
        User::factory()->create();
        $createdShipping = Shipping::factory()->create(['code' => 'pickup']);
        $shipping = Shipping::find($createdShipping->id);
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
        $this->assertEquals($shipping->title, $order->shippingTitle);
    }

    public function test_an_order_can_get_payment(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $createdPayment = Payment::factory()->create(['code' => 'cod']);
        $payment = Payment::find($createdPayment->id);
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
        $this->assertEquals($payment, $order->getPayment());
        $this->assertInstanceOf(Payment::class, $order->getPayment());
    }

    public function test_an_order_can_get_payment_title_attribute(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $createdPayment = Payment::factory()->create(['code' => 'cod']);
        $payment = Payment::find($createdPayment->id);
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
        $this->assertEquals($payment->title, $order->paymentTitle);
    }

    public function test_an_order_can_check_is_valid_attribute(): void
    {
        User::factory()->create();
        $shippingPickup = Shipping::factory()->create(['code' => 'pickup']);
        $shippingClick = Shipping::factory()->create(['code' => 'click']);
        $shippingTest = Shipping::factory()->create(['code' => 'test_shipping']);
        $paymentCod = Payment::factory()->create(['code' => 'cod']);
        $paymentTest = Payment::factory()->create(['code' => 'test_payment']);
        $order = Order::factory()->create([
            'shipping_id'    => $shippingPickup->id,
            'payment_id'     => $paymentCod->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $orderWithInvalidPayment = Order::factory()->create([
            'shipping_id'    => $shippingClick->id,
            'payment_id'     => $paymentCod->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $orderWithInvalidCart = Order::factory()->create([
            'shipping_id'    => $shippingPickup->id,
            'payment_id'     => $paymentCod->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $orderWithInvalidShippingAndPayment = Order::factory()->create([
            'shipping_id'    => $shippingTest->id,
            'payment_id'     => $paymentTest->id,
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
            OrderProduct::factory()->create([
                'order_id'   => $orderWithInvalidPayment->id,
                'product_id' => $productId,
            ]);
            OrderProduct::factory()->create([
                'order_id'   => $orderWithInvalidShippingAndPayment->id,
                'product_id' => $productId,
            ]);
        }
        OrderContact::factory()->create(['order_id' => $order->id]);
        OrderContact::factory()->create(['order_id' => $orderWithInvalidPayment->id]);
        OrderContact::factory()->create(['order_id' => $orderWithInvalidCart->id]);
        OrderContact::factory()->create(['order_id' => $orderWithInvalidShippingAndPayment->id]);
        $this->assertTrue($order->isValid);
        $this->assertFalse($orderWithInvalidPayment->isValid);
        $this->assertFalse($orderWithInvalidCart->isValid);
        $this->assertFalse($orderWithInvalidShippingAndPayment->isValid);
    }

    public function test_an_order_can_get_error_attribute(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'test_shipping']);
        $payment = Payment::factory()->create(['code' => 'test_payment']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $order->isValid;
        $error = implode(', ', ['cart' => 'Корзина пуста']);
        $this->assertEquals($error, $order->error);
    }

    public function test_an_order_can_edit_attribute(): void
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'paid',
        ]);
        $this->assertTrue($order->canEdit);
        $this->assertFalse($order2->canEdit);
    }

    public function test_an_order_can_next_attribute(): void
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'completed',
            'payment_status' => 'paid',
        ]);
        $this->assertTrue($order->canNext);
        $this->assertFalse($order2->canNext);
    }

    public function test_an_order_can_complete_attribute(): void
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'canceled',
            'payment_status' => 'not_paid',
        ]);
        $this->assertTrue($order->canComplete);
        $this->assertFalse($order2->canComplete);
    }

    public function test_an_order_can_reset_attribute(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'in_process',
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $this->assertTrue($order->canReset);
        $this->assertFalse($order2->canReset);
    }

    public function test_an_order_can_cancel_attribute(): void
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'completed',
            'payment_status' => 'paid',
        ]);
        $this->assertTrue($order->canCancel);
        $this->assertFalse($order2->canCancel);
    }

    public function test_an_order_can_user_click_attribute(): void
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
        $this->assertFalse($order->canUserClick);
    }

    public function test_an_order_can_user_cancel_attribute(): void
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
        $this->assertFalse($order->canUserCancel);
    }

    public function test_an_order_can_get_status_info_attribute(): void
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
        $statusInfo = [
            'code'  => 'created',
            'title' => 'Создан',
            'next'  => 'in_process',
        ];
        $this->assertEquals($statusInfo, $order->statusInfo);
    }

    public function test_an_order_can_get_status_title_attribute(): void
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
        $this->assertEquals('Создан', $order->statustitle);
    }

    public function test_an_order_can_pay_attribute(): void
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'completed',
            'payment_status' => 'paid',
        ]);
        $this->assertTrue($order->canPay);
        $this->assertFalse($order2->canPay);
    }

    public function test_an_order_can_refund_attribute(): void
    {
        User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        $order = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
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
        $order2 = Order::factory()->create([
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'canceled',
            'payment_status' => 'not_paid',
        ]);
        $this->assertTrue($order->canRefund);
        $this->assertFalse($order2->canRefund);
    }

    public function test_an_order_can_user_pay_attribute(): void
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
        $this->assertFalse($order->canUserPay);
    }

    public function test_an_order_can_get_payment_status_info_attribute(): void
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
        $statusInfo = [
            'code'  => 'not_paid',
            'title' => 'Не оплачен',
        ];
        $this->assertEquals($statusInfo, $order->paymentStatusInfo);
    }

    public function test_an_order_can_get_payment_status_title_attribute(): void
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
        $this->assertEquals('Не оплачен', $order->paymentStatustitle);
    }
}
