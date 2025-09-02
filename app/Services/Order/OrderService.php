<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Shipping;
use App\Services\Cart\CartService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Payment\AllPaymentsService;
use App\Services\Shipping\AbstractShippingService;
use App\Services\Shipping\AllShippingsService;

class OrderService
{
    private CartService $cartService;
    private AbstractShippingService $shippingService;
    private AbstractPaymentService $paymentService;
    private Shipping $shipping;
    private Payment $payment;

    public function __construct(array $data)
    {
        $this->initCartService($data);
        $this->initShippingService($data);
        $this->initPaymentService($data);
    }

    private function initCartService(array $data): void
    {
        $this->cartService = new CartService($this);
        $this->cartService->init($data['cart'] ?? []);
    }

    private function initShippingService(array $data): void
    {
        $shippingId = (int)($data['shipping_id'] ?? 0);
        if ($shippingId === 0) {
            return;
        }
        $allShippings = new AllShippingsService($this);
        $shipping = Shipping::find($shippingId);
        if (empty($shipping)) {
            return;
        }
        $this->shipping = $shipping;
        $this->shippingService = $allShippings->getShippingByCode($this->shipping->code);
    }

    private function initPaymentService(array $data): void
    {
        $paymentId = (int)($data['payment_id'] ?? 0);
        if ($paymentId === 0) {
            return;
        }
        $allPayments = new AllPaymentsService($this);
        $payment = Payment::find($paymentId);
        if (empty($payment)) {
            return;
        }
        $this->payment = $payment;
        $this->paymentService = $allPayments->getPaymentByCode($this->payment->code);
    }

    public function getCartService(): CartService
    {
        return $this->cartService;
    }

    public function setCartService(CartService $cartService): void
    {
        $this->cartService = $cartService;
    }

    public function getShippingService(): AbstractShippingService
    {
        return $this->shippingService;
    }

    public function setShippingService(AbstractShippingService $shippingService): void
    {
        $this->shippingService = $shippingService;
    }

    public function getPaymentService(): AbstractPaymentService
    {
        return $this->paymentService;
    }

    public function setPaymentService(AbstractPaymentService $paymentService): void
    {
        $this->paymentService = $paymentService;
    }

    public function storeOrderForAuthUser(array $data): Order
    {
        return $this->storeOrder(array_merge($data, [
            'user_id' => auth()->user()->id,
        ]));
    }

    public function storeOrder(array $data): Order
    {
        $order = Order::create([
            'user_id'     => $data['user_id'],
            'shipping_id' => $data['shipping_id'],
            'payment_id'  => $data['payment_id'],
            'total_price' => $this->getOrderTotal(),
        ]);
        $this->storeOrderProducts($order);
        $this->storeOrderContacts($order, $data);
        return $order;
    }

    private function storeOrderProducts(Order $order): array
    {
        $orderProducts = [];
        foreach ($this->getCartService()->getCart() as $item) {
            $product = $item['product'];
            $orderProduct = OrderProduct::create([
                'order_id'    => $order->id,
                'product_id'  => $product['id'],
                'title'       => $product['title'],
                'price'       => $product['price'],
                'quantity'    => $item['quantity'],
                'price_total' => $product['price'] * $item['quantity'],
            ]);
            $orderProducts[$orderProduct->id] = $orderProduct;
        }
        return $orderProducts;
    }

    private function storeOrderContacts(Order $order, array $data): OrderContact
    {
        return OrderContact::create([
            'order_id'   => $order->id,
            'name'       => $data['contact_name'],
            'surname'    => $data['contact_surname'] ?? '',
            'patronymic' => $data['contact_patronymic'] ?? '',
            'email'      => $data['contact_email'],
            'address'    => $data['contact_address'],
        ]);
    }

    public function getOrderTotal(): float
    {
        return $this->getCartService()->getCartTotal() + $this->getShippingService()->getCost();
    }
}
