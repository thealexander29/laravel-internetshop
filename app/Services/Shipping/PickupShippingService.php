<?php

namespace App\Services\Shipping;

class PickupShippingService extends AbstractShippingService
{
    public function getCode(): string
    {
        return 'pickup';
    }

    public function isDefault(): bool
    {
        return true;
    }
}
