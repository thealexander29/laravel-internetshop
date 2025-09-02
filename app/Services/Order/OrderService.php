<?php

namespace App\Services\Order;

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
        $this->shipping = Shipping::find($shippingId);
        $this->shippingService = $allShippings->getShippingByCode($this->shipping->code);
    }

    private function initPaymentService(array $data): void
    {
        $paymentId = (int)($data['payment_id'] ?? 0);
        if ($paymentId === 0) {
            return;
        }
        $allPayments = new AllPaymentsService($this);
        $this->payment = Payment::find($paymentId);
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
}
