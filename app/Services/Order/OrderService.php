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
use Illuminate\Support\Facades\Config;

class OrderService
{
    private ?Order $order = null;
    private CartService $cartService;
    private ?AbstractShippingService $shippingService;
    private ?AbstractPaymentService $paymentService;
    private array $errors = [];
    private array $configStatus = [];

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

    public function isValid(): bool
    {
        return $this->isValidCart() && $this->isValidShipping() && $this->isValidPayment();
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

    private function addError(string $key, string $message): void
    {
        $this->errors[$key][] = $message;
    }

    public function getErrors(): array
    {
        return $this->errors;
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
        if ($order) {
            $this->storeOrderProducts();
            $this->storeOrderContacts($data);
        }
        $this->setOrder($order);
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

    public function getOrderTotal(): float
    {
        return $this->getCartService()->getCartTotal() + $this->getShippingService()->getCost();
    }

    private function initConfigStatus(): void
    {
        $this->configStatus = Config::get('order_status') ?? [];
    }

    private function getConfigStatus(): array
    {
        if (empty($this->configStatus)) {
            $this->initConfigStatus();
        }
        return $this->configStatus;
    }

    private function getStatuses(): array
    {
        return $this->getConfigStatus()['statuses'] ?? [];
    }

    public function getStatusInfo(string $status): array
    {
        return $this->getStatuses()[$status] ?? [];
    }

    public function getNextStatusCode(?string $currentStatus = null): ?string
    {
        if ($currentStatus === null) {
            $currentStatus = $this->getOrder()->status;
        }
        $nextStatusCode = $this->getStatuses()[$currentStatus]['next'] ?? null;
        if ($nextStatusCode === null || empty($this->getShippingService()?->getCode())) {
            return null;
        }
        $nextStatus = $this->getStatusInfo($nextStatusCode);
        if (empty($nextStatus['skip_shippings'])) {
            return $nextStatusCode;
        }
        return in_array($this->getShippingService()->getCode(), $nextStatus['skip_shippings'], true)
            ? $this->getNextStatusCode($nextStatusCode)
            : $nextStatusCode;
    }

    public function getDefaultStatus(): string
    {
        return $this->getConfigStatus()['default_status'] ?? '';
    }

    public function getCompletedStatus(): string
    {
        return $this->getConfigStatus()['complete_status'] ?? '';
    }

    public function getCancelStatus(): string
    {
        return $this->getConfigStatus()['cancel_status'] ?? '';
    }

    public function getErrorStatus(): string
    {
        return $this->getConfigStatus()['error_status'] ?? '';
    }

    public function canNext(): bool
    {
        return $this->getNextStatusCode() !== null;
    }

    public function canReset(): bool
    {
        return $this->getOrder()?->status !== $this->getDefaultStatus();
    }

    public function canComplete(): bool
    {
        return in_array($this->getOrder()?->status, [
                $this->getCompletedStatus(),
                $this->getCancelStatus(),
                $this->getErrorStatus(),
            ], true) === false;
    }

    public function canCancel(): bool
    {
        return $this->getOrder()?->status !== $this->getCancelStatus();
    }
}
