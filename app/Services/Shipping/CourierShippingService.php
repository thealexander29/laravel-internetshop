<?php

namespace App\Services\Shipping;

class CourierShippingService extends AbstractShippingService
{
    public function getCode(): string
    {
        return 'courier';
    }

    public function getCost(): float
    {
        $config = $this->getConfig();
        $cartTotal = $this->getOrderService()->getCartService()->getCartTotal();
        return $cartTotal < $config['cart_total']['to'] ? $config['cost']['value'] : 0;
    }
}
