<?php

namespace App\Models;

use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use App\Services\Shipping\AbstractShippingService;
use App\Services\Shipping\AllShippingsService;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $table = 'shippings';
    protected $guarded = false;
    private ?OrderService $orderService = null;
    private ?AbstractShippingService $shippingService = null;

    public function initOrderService(array $data = []): void
    {
        $this->orderService = new OrderService(orderDataService: new OrderDataService($data));
    }

    private function initShippingService(): void
    {
        if ($this->orderService === null) {
            $this->initOrderService();
        }
        $allShippingsService = new AllShippingsService($this->orderService);
        $this->shippingService = $allShippingsService->getShippingByCode($this->code);
    }

    public function getShippingService(): ?AbstractShippingService
    {
        if ($this->shippingService === null) {
            $this->initShippingService();
        }
        return $this->shippingService;
    }

    public function getCostAttribute(): float
    {
        return $this->getShippingService()->getCost();
    }

    public function getIsDefaultAttribute(): bool
    {
        return $this->getShippingService()->isDefault();
    }

    public function getNeedAddressAttribute(): bool
    {
        return $this->getShippingService()->needAddress();
    }

    public function getIsValidAttribute(): bool
    {
        return $this->getShippingService()->isValid();
    }
}
