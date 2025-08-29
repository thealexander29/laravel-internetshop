<?php

namespace App\Services\Shipping;

abstract class AbstractShippingService implements InterfaceShippingService
{
    public function getCost(): float
    {
        return 0;
    }
}
