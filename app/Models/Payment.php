<?php

namespace App\Models;

use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Payment\AllPaymentsService;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $guarded = false;
    private ?OrderService $orderService = null;
    private ?AbstractPaymentService $paymentService = null;

    public function initOrderService(array $data = []): void
    {
        $this->orderService = new OrderService(orderDataService: new OrderDataService($data));
    }

    private function initPaymentService(): void
    {
        if ($this->orderService === null) {
            $this->initOrderService();
        }
        $allPaymentsService = new AllPaymentsService($this->orderService);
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

    public function getIsValidAttribute(): bool
    {
        return $this->getPaymentService()->isValid();
    }
}
