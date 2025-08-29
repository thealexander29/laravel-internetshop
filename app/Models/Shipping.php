<?php

namespace App\Models;

use App\Services\Shipping\AbstractShippingService;
use App\Services\Shipping\AllShippingService;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $table = 'shippings';
    protected $guarded = false;
    private ?AbstractShippingService $shippingService = null;

    private function initShippingService(): void
    {
        $allShippingService = new AllShippingService();
        $this->shippingService = $allShippingService->getShippingByCode($this->code);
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
}
