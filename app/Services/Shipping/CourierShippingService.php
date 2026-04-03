<?php

namespace App\Services\Shipping;

class CourierShippingService extends AbstractShippingService
{
    public const CODE = 'courier';

    public function getCode(): string
    {
        return self::CODE;
    }

    public function getCost(): float
    {
        $config = $this->getConfig();
        $cartTotal = $this->getOrderService()->getCartService()->getTotal();
        return $cartTotal < $config['cart_total']['to'] ? $config['cost']['value'] : 0;
    }
}
