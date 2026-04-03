<?php

namespace App\Services\Shipping;

class PickupShippingService extends AbstractShippingService
{
    public const CODE = 'pickup';

    public function getCode(): string
    {
        return self::CODE;
    }

    public function isDefault(): bool
    {
        return true;
    }
}
