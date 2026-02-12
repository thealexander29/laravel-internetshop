<?php

namespace App\Models;

use App\Http\Filters\SubscriptionFilter;
use App\Models\Traits\WithFilterData;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use WithFilterData;

    protected $table = 'subscriptions';
    protected $guarded = false;
    private ?SubscriptionService $subscriptionService = null;

    public function initService(): void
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

    public static function getTypes(): array
    {
        $service = new SubscriptionService();
        return $service->getSubscriptionTypes();
    }

    public function getTitleAttribute(): ?string
    {
        return self::getTypes()[$this->type] ?? null;
    }
}
