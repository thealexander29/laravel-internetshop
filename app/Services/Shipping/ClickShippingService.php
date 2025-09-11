<?php

namespace App\Services\Shipping;

class ClickShippingService extends AbstractShippingService
{
    public function getCode(): string
    {
        return 'click';
    }

    public function getCost(): float
    {
        $config = $this->getConfig();
        $cartTotal = $this->getOrderService()->getCartService()->getCartTotal();
        return max($config['min_cost'], $cartTotal * $config['cost']['value'] / 100);
    }
}
