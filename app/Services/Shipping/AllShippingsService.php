<?php

namespace App\Services\Shipping;

use App\Services\Order\OrderService;

class AllShippingsService
{
    private array $shippings;

    public function __construct(OrderService $orderService)
    {
        $this->shippings = [
            'pickup'  => new PickupShippingService($orderService),
            'courier' => new CourierShippingService($orderService),
            'click'   => new ClickShippingService($orderService),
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
