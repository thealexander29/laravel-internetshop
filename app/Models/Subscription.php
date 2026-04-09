<?php

namespace App\Models;

use App\Http\Filters\SubscriptionFilter;
use App\Models\Traits\WithFilterData;
use App\Services\Subscription\SubscriptionService;
use App\Services\SubscriptionType\SubscriptionTypeService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use HasFactory;
    use WithFilterData;

    private const ENTITY_NAME = 'subscription';
    private const AVAILABLE_SORTS = [
        'id',
        'email',
        'subscription_type_id',
        'created_at',
        'updated_at',
    ];
    protected $table = 'subscriptions';
    protected $guarded = false;
    private ?SubscriptionService $subscriptionService = null;

    private function initService(): void
    {
        $this->subscriptionService = new SubscriptionService($this);
    }

    public function getService(): SubscriptionService
    {
        if ($this->subscriptionService === null) {
            $this->initService();
        }
        return $this->subscriptionService;
    }

    public static function getFilter(array $data): SubscriptionFilter
    {
        return app()->make(SubscriptionFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function subscriptionType(): BelongsTo
    {
        return $this->belongsTo(SubscriptionType::class);
    }

    public function getSubscriptionType(): ?SubscriptionType
    {
        $subscriptionTypeService = new SubscriptionTypeService();
        return $subscriptionTypeService->getSubscriptionTypeBySubscription($this);
    }

    public function getTypeAttribute(): ?string
    {
        return $this->getSubscriptionType()?->code;
    }

    public function getTitleAttribute(): ?string
    {
        return $this->getSubscriptionType()?->title;
    }
}
