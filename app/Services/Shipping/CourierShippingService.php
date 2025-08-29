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
        return 100;
    }
}
