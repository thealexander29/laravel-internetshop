<?php

namespace App\Models;

use App\Services\Shipping\AbstractShippingService;
use App\Services\Shipping\AllShippingsService;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $table = 'shippings';
    protected $guarded = false;
    private ?AbstractShippingService $shippingService = null;

    private function initShippingService(): void
    {
        $allShippingsService = new AllShippingsService();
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
}
