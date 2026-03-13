<?php

namespace App\Models;

use App\Http\Filters\OrderFilter;
use App\Models\Traits\WithFilterData;
use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use App\Services\Order\OrderStatusService;
use App\Services\Order\PaymentStatusService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Shipping\AbstractShippingService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Config;

class Order extends Model
{
    use HasFactory;
    use WithFilterData;

    const ENTITY_NAME = 'order';
    const AVAILABLE_SORTS = [
        'id',
        'shipping_id',
        'payment_id',
        'status',
        'payment_status',
        'total',
        'created_at',
        'updated_at',
    ];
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

    public function getCartService(): CartService
    {
        return $this->getOrderService()->getCartService();
    }

    public function getShippingService(): ?AbstractShippingService
    {
        return $this->getOrderService()->getShippingService();
    }

    public function getPaymentService(): ?AbstractPaymentService
    {
        return $this->getOrderService()->getPaymentService();
    }

    public function getOrderStatusService(): OrderStatusService
    {
        return $this->getOrderService()->getOrderStatusService();
    }

    public function getPaymentStatusService(): PaymentStatusService
    {
        return $this->getOrderService()->getPaymentStatusService();
    }

    public static function getFilter(array $data): OrderFilter
    {
        return app()->make(OrderFilter::class, ['queryParams' => array_filter($data)]);
    }

    public static function getShippings(): array
    {
        $shippings = [];
        $configShippings = Config::get('shipping') ?? [];
        foreach ($configShippings as $key => $params) {
            $shippings[$key] = $params;
        }
        return $shippings;
    }

    public static function getPayments(): array
    {
        $payments = [];
        $configPayments = Config::get('payment') ?? [];
        foreach ($configPayments as $key => $params) {
            $payments[$key] = $params;
        }
        return $payments;
    }

    public static function getStatuses(): array
    {
        $orderStatuses = [];
        $configOrderStatuses = Config::get(OrderStatusService::CONFIG_NAME)['statuses'] ?? [];
        foreach ($configOrderStatuses as $key => $configOrderStatus) {
            $orderStatuses[$key] = $configOrderStatus['title'];
        }
        return $orderStatuses;
    }

    public static function getPaymentStatuses(): array
    {
        $paymentStatuses = [];
        $configPaymentStatuses = Config::get(PaymentStatusService::CONFIG_NAME)['statuses'] ?? [];
        foreach ($configPaymentStatuses as $key => $configPaymentStatus) {
            $paymentStatuses[$key] = $configPaymentStatus['title'];
        }
        return $paymentStatuses;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipping(): BelongsTo
    {
        return $this->belongsTo(Shipping::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(OrderProduct::class);
    }

    public function contact(): HasOne
    {
        return $this->hasOne(OrderContact::class);
    }

    public function getCartAttribute(): array
    {
        $cart = [];
        foreach ($this->products as $orderProduct) {
            $cart[] = [
                'id'  => $orderProduct->product_id,
                'qty' => $orderProduct->quantity,
            ];
        }
        return $cart;
    }

    public function isAuthUser(): bool
    {
        return $this->user->id === auth()->user()->id;
    }

    public function getShipping(): ?Shipping
    {
        return $this->getShippingService()?->getShipping();
    }

    public function getShippingTitleAttribute(): ?string
    {
        return $this->getShipping()?->title;
    }

    public function getPayment(): ?Payment
    {
        return $this->getPaymentService()?->getPayment();
    }

    public function getPaymentTitleAttribute(): ?string
    {
        return $this->getPayment()?->title;
    }

    public function getIsValidAttribute(): bool
    {
        return $this->getOrderService()->isValid();
    }

    public function getErrorAttribute(): string
    {
        $messages = [];
        foreach ($this->getOrderService()->getErrors() as $error) {
            $messages[] = implode(', ', $error);
        }
        return implode(', ', $messages);
    }

    public function getCanEditAttribute(): bool
    {
        return $this->getOrderService()->canEdit();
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

    public function getCanUserClickAttribute(): bool
    {
        return $this->getOrderStatusService()->canUserClick();
    }

    public function getCanUserCancelAttribute(): bool
    {
        return $this->getOrderStatusService()->canUserCancel();
    }

    public function getStatusInfoAttribute(): array
    {
        return $this->getOrderStatusService()->getStatusInfo();
    }

    public function getStatusTitleAttribute(): ?string
    {
        return $this->getOrderStatusService()->getStatusInfo()['title'] ?? $this->status;
    }

    public function getCanPayAttribute(): bool
    {
        return $this->getPaymentStatusService()->canPay();
    }

    public function getCanRefundAttribute(): bool
    {
        return $this->getPaymentStatusService()->canRefund();
    }

    public function getCanUserPayAttribute(): bool
    {
        return $this->getPaymentStatusService()->canUserPay();
    }

    public function getPaymentStatusInfoAttribute(): array
    {
        return $this->getPaymentStatusService()->getStatusInfo();
    }

    public function getPaymentStatusTitleAttribute(): ?string
    {
        return $this->getPaymentStatusService()->getStatusInfo()['title'] ?? $this->payment_status;
    }
}
