<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Cart\CartService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Shipping\AbstractShippingService;
use Illuminate\Database\Eloquent\Collection;

interface OrderServiceInterface
{
    public function getOrder(): ?Order;

    public function setOrder(Order $order): void;

    public function getOrderDataService(): OrderDataService;

    public function getCartService(): CartService;

    public function getShippingService(): ?AbstractShippingService;

    public function getPaymentService(): ?AbstractPaymentService;

    public function getOrderStatusService(): OrderStatusService;

    public function getPaymentStatusService(): PaymentStatusService;

    public function isValid(): bool;

    public function isValidData(): bool;

    public function storeOrderForAuthUser(): Order|false;

    public function storeOrder(): Order|false;

    public function updateOrder(): bool;

    public function getSubTotal(bool $withCalculate = false): float;

    public function getDiscount(bool $withCalculate = false): float;

    public function getDelivery(bool $withCalculate = false): float;

    public function getTotal(bool $withCalculate = false): float;

    public function canEdit(): bool;

    public function getValidShippings(): array;

    public function getValidPayments(): array;

    public function getUserOrders(): Collection;
}
