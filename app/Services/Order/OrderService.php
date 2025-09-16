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
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService implements OrderServiceInterface
{
    private ?Order $order = null;
    private CartService $cartService;
    private ?AbstractShippingService $shippingService = null;
    private ?AbstractPaymentService $paymentService = null;
    private OrderStatusService $orderStatusService;
    private PaymentStatusService $paymentStatusService;
    private array $errors = [];

    public function __construct(?Order $order = null, array $data = [])
    {
        $order ? $this->initFromOrder($order) : $this->initFromData($data);
    }

    private function initFromOrder(Order $order): void
    {
        $this->initFromData([
            'cart'        => $order->cart,
            'shipping_id' => $order->shipping_id,
            'payment_id'  => $order->payment_id,
        ]);
        $this->setOrder($order);
    }

    private function initFromData(array $data): void
    {
        $this->initCartService($data);
        $this->initShippingService($data);
        $this->initPaymentService($data);
        $this->initOrderStatusService();
        $this->initPaymentStatusService();
    }

    private function initCartService(array $data): void
    {
        $cartData = $data['cart'] ?? [];
        $this->cartService = new CartService($this, $cartData);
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
        $this->shippingService = $allShippings->getShippingByCode($shipping->code);
        if ($this->shippingService) {
            $this->shippingService->setShipping($shipping);
        }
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
        $this->paymentService = $allPayments->getPaymentByCode($payment->code);
        if ($this->paymentService) {
            $this->paymentService->setPayment($payment);
        }
    }

    private function initOrderStatusService(): void
    {
        $this->orderStatusService = new OrderStatusService($this);
    }

    private function initPaymentStatusService(): void
    {
        $this->paymentStatusService = new PaymentStatusService($this);
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(Order $order): void
    {
        $this->order = $order;
    }

    public function getCartService(): CartService
    {
        return $this->cartService;
    }

    public function getShippingService(): ?AbstractShippingService
    {
        return $this->shippingService;
    }

    public function getPaymentService(): ?AbstractPaymentService
    {
        return $this->paymentService;
    }

    public function getOrderStatusService(): OrderStatusService
    {
        return $this->orderStatusService;
    }

    public function getPaymentStatusService(): PaymentStatusService
    {
        return $this->paymentStatusService;
    }

    public function isValid(): bool
    {
        return $this->isValidCart() && $this->isValidShipping() && $this->isValidPayment() && empty($this->getErrors());
    }

    private function isValidCart(): bool
    {
        if ($this->getCartService()->isValid() === false) {
            $this->addError('cart', 'Cart is empty');
            return false;
        }
        return true;
    }

    private function isValidShipping(): bool
    {
        $shippingService = $this->getShippingService();
        if ($shippingService === null) {
            $this->addError('shipping', 'Shipping is empty');
            return false;
        }
        if ($shippingService->isValid() === false) {
            $this->addError('shipping', 'Shipping is not valid');
            return false;
        }
        return true;
    }

    private function isValidPayment(): bool
    {
        $paymentService = $this->getPaymentService();
        if ($paymentService === null) {
            $this->addError('payment', 'Payment is empty');
            return false;
        }
        if ($paymentService->isValid() === false) {
            $this->addError('payment', 'Payment is not valid');
            return false;
        }
        return true;
    }

    public function isValidData(array $data): bool
    {
        if ($this->isValid() === false) {
            return false;
        }
        if ($this->getShippingService()->needAddress() && empty($data['contact_address'])) {
            $this->addError('contact_address', 'Address is required for selected shipping');
            return false;
        }
        return true;
    }

    public function addError(string $key, string $message): void
    {
        $this->errors[$key][] = $message;
    }

    public function getError(): string
    {
        foreach ($this->getErrors() as $errorGroup) {
            return reset($errorGroup) ?? '';
        }
        return '';
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function storeOrderForAuthUser(array $data): Order|false
    {
        return $this->storeOrder(array_merge($data, [
            'user_id' => auth()->user()->id,
        ]));
    }

    public function storeOrder(array $data): Order|false
    {
        if ($this->isValidData($data) === false) {
            return false;
        }
        try {
            DB::beginTransaction();
            $order = Order::create([
                'user_id'     => $data['user_id'],
                'shipping_id' => $data['shipping_id'],
                'payment_id'  => $data['payment_id'],
                'total_price' => $this->getTotal(),
            ]);
            if ($order) {
                $this->setOrder($order);
                $this->storeOrderProducts();
                $this->storeOrderContacts($data);
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            $this->addError('cart', 'Создание заказа недоступно по техническим причинам');
            return false;
        }
        return $order;
    }

    private function storeOrderProducts(): array
    {
        $orderProducts = [];
        foreach ($this->getCartService()->getCart() as $item) {
            $product = $item['product'];
            $orderProduct = OrderProduct::create([
                'order_id'    => $this->getOrder()->id,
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

    private function storeOrderContacts(array $data): OrderContact
    {
        return OrderContact::create([
            'order_id'   => $this->getOrder()->id,
            'name'       => $data['contact_name'],
            'surname'    => $data['contact_surname'] ?? '',
            'patronymic' => $data['contact_patronymic'] ?? '',
            'email'      => $data['contact_email'],
            'address'    => $data['contact_address'],
        ]);
    }

    public function getTotal(): float
    {
        return $this->getCartService()->getSubTotal() + $this->getShippingService()->getCost();
    }
}
