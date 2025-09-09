<?php

namespace App\Models;

use App\Services\Order\OrderService;
use App\Services\Order\OrderStatusService;
use App\Services\Order\PaymentStatusService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Order extends Model
{
    protected $table = 'orders';
    protected $guarded = false;
    private ?OrderService $orderService = null;

    public function initOrderService(): void
    {
        $this->orderService = new OrderService($this);
    }

    public function getOrderService(): OrderService
    {
        if ($this->orderService === null) {
            $this->initOrderService();
        }
        return $this->orderService;
    }

    public function getOrderStatusService(): OrderStatusService
    {
        return $this->getOrderService()->getOrderStatusService();
    }

    public function getPaymentStatusService(): PaymentStatusService
    {
        return $this->getOrderService()->getPaymentStatusService();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getOrderProducts(): Collection
    {
        return OrderProduct::where('order_id', $this->id)->get();
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'order_products', 'order_id', 'product_id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(OrderContact::class);
    }

    public function getCartAttribute(): array
    {
        $cart = [];
        foreach ($this->getOrderProducts() as $orderProduct) {
            $cart[] = [
                'id'  => $orderProduct->product_id,
                'qty' => $orderProduct->quantity,
            ];
        }
        return $cart;
    }

    private function setStatus(string $status): bool
    {
        return $this->update([
            'status' => $status,
        ]);
    }

    public function reset(): bool
    {
        return $this->setStatus($this->getOrderStatusService()->getDefaultStatus());
    }

    public function complete(): bool
    {
        return $this->setStatus($this->getOrderStatusService()->getCompletedStatus());
    }

    public function cancel(): bool
    {
        return $this->setStatus($this->getOrderStatusService()->getCancelStatus());
    }

    public function setNextStatus(): bool
    {
        $nextStatusCode = $this->getOrderStatusService()->getNextStatusCode() ?? null;
        return $nextStatusCode !== null && $this->setStatus($nextStatusCode);
    }

    public function getCanNextAttribute(): bool
    {
        return $this->getOrderStatusService()->canNext();
    }

    public function getCanCompleteAttribute(): bool
    {
        return $this->getOrderStatusService()->canComplete();
    }

    public function getCanResetAttribute(): bool
    {
        return $this->getOrderStatusService()->canReset();
    }

    public function getCanCancelAttribute(): bool
    {
        return $this->getOrderStatusService()->canCancel();
    }

    public function getStatusInfoAttribute(): array
    {
        return $this->getOrderStatusService()->getStatusInfo($this->status);
    }

    private function setPaymentStatus(string $paymentStatus): bool
    {
        return $this->update([
            'payment_status' => $paymentStatus,
        ]);
    }

    public function pay(): bool
    {
        return $this->setPaymentStatus($this->getPaymentStatusService()->getPaidStatus());
    }

    public function refund(): bool
    {
        return $this->setPaymentStatus($this->getPaymentStatusService()->getDefaultStatus());
    }

    public function getCanPayAttribute(): bool
    {
        return $this->getPaymentStatusService()->canPay();
    }

    public function getCanRefundAttribute(): bool
    {
        return $this->getPaymentStatusService()->canRefund();
    }

    public function getPaymentStatusInfoAttribute(): array
    {
        return $this->getPaymentStatusService()->getStatusInfo($this->payment_status);
    }
}
