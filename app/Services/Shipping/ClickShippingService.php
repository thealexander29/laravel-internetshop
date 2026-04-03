<?php

namespace App\Services\Shipping;

class ClickShippingService extends AbstractShippingService
{
    public const CODE = 'click';

    public function getCode(): string
    {
        return self::CODE;
    }

    public function getCost(): float
    {
        $config = $this->getConfig();
        $cartTotal = $this->getOrderService()->getCartService()->getTotal();
        return max($config['min_cost'], $cartTotal * $config['cost']['value'] / 100);
    }
}
