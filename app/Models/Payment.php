<?php

namespace App\Models;

use App\Services\Payment\AbstractPaymentService;
use App\Services\Payment\AllPaymentsService;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $guarded = false;
    private ?AbstractPaymentService $paymentService = null;

    private function initPaymentService(): void
    {
        $allPaymentsService = new AllPaymentsService();
        $this->paymentService = $allPaymentsService->getPaymentByCode($this->code);
    }

    public function getPaymentService(): ?AbstractPaymentService
    {
        if ($this->paymentService === null) {
            $this->initPaymentService();
        }
        return $this->paymentService;
    }

    public function getIsDefaultAttribute(): bool
    {
        return $this->getPaymentService()->isDefault();
    }
}
