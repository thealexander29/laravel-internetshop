<?php

namespace App\Services\Cart;

use App\Services\Order\OrderService;

interface CartServiceInterface
{
    public function getOrderService(): OrderService;

    public function getCart(): array;

    public function getSubTotal(): float;

    public function getDiscount(): float;

    public function getTotal(): float;

    public function isValid(): bool;
}
