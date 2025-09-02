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
        $cartTotal = $this->orderService->getCartService()->getTotal();
        return max($config['max_cost'], $cartTotal * $config['cost']['value'] / 100);
    }
}
