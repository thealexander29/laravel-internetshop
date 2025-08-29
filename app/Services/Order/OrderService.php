<?php

namespace App\Services\Order;

use App\Services\Cart\CartService;
use App\Services\Shipping\AbstractShippingService;

class OrderService
{
    private CartService $cartService;
    private AbstractShippingService $shippingService;

    public function __construct(CartService $cartService, AbstractShippingService $shippingService)
    {
        $this->cartService = $cartService;
        $this->shippingService = $shippingService;
    }

    public function getCartService(): CartService
    {
        return $this->cartService;
    }

    public function getShippingService(): AbstractShippingService
    {
        return $this->shippingService;
    }
}
