<?php

namespace App\Models;

use App\Services\Order\OrderService;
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

    private function setStatus(string $status): bool
    {
        return $this->update([
            'status' => $status,
        ]);
    }

    public function setDefaultStatus(): bool
    {
        return $this->setStatus($this->getOrderService()->getDefaultStatus());
    }

    public function setCompletedStatus(): bool
    {
        return $this->setStatus($this->getOrderService()->getCompletedStatus());
    }

    public function setCancelStatus(): bool
    {
        return $this->setStatus($this->getOrderService()->getCancelStatus());
    }

    public function setNextStatus(): bool
    {
        $nextStatusCode = $this->getOrderService()->getNextStatusCode() ?? null;
        return $nextStatusCode !== null && $this->setStatus($nextStatusCode);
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

    public function getCanNextAttribute(): bool
    {
        return $this->getOrderService()->canNext();
    }

    public function getCanCompleteAttribute(): bool
    {
        return $this->getOrderService()->canComplete();
    }

    public function getCanResetAttribute(): bool
    {
        return $this->getOrderService()->canReset();
    }

    public function getCanCancelAttribute(): bool
    {
        return $this->getOrderService()->canCancel();
    }

    public function getStatusInfoAttribute(): array
    {
        return $this->getOrderService()->getStatusInfo($this->status);
    }
}
