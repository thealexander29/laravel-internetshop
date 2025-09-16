<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Services\Cart\CartService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Shipping\AbstractShippingService;

interface OrderServiceInterface
{
    public function getOrder(): ?Order;

    public function setOrder(Order $order): void;

    public function getCartService(): CartService;

    public function getShippingService(): ?AbstractShippingService;

    public function getPaymentService(): ?AbstractPaymentService;

    public function getOrderStatusService(): OrderStatusService;

    public function getPaymentStatusService(): PaymentStatusService;

    public function isValid(): bool;

    public function isValidData(array $data): bool;

    public function addError(string $key, string $message): void;

    public function getError(): string;

    public function getErrors(): array;

    public function storeOrderForAuthUser(array $data): Order|false;

    public function storeOrder(array $data): Order|false;

    public function getTotal(): float;
}
