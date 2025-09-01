<?php

namespace App\Services\Shipping;

class AllShippingsService
{
    private array $shippings;

    public function __construct()
    {
        $this->shippings = [
            'pickup'  => new PickupShippingService(),
            'courier' => new CourierShippingService(),
            'click'   => new ClickShippingService(),
        ];
    }

    public function getShippings(): array
    {
        return $this->shippings;
    }

    public function getShippingByCode(string $code): ?AbstractShippingService
    {
        return $this->shippings[$code] ?? null;
    }
}
