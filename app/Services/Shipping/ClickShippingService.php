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
        return 200;
    }
}
