<?php

namespace App\Models;

use App\Http\Filters\SubscriptionFilter;
use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Subscription extends Model
{
    use WithFilterData;

    const TYPE_NEWS = 'news';
    const TYPE_PRODUCTS = 'products';
    protected $table = 'subscriptions';
    protected $guarded = false;

    public static function getFilter(array $data): SubscriptionFilter
    {
        return app()->make(SubscriptionFilter::class, ['queryParams' => array_filter($data)]);
    }

    public static function getTypes(): array
    {
        return [
            self::TYPE_NEWS     => 'Подписка на новости',
            self::TYPE_PRODUCTS => 'Подписка на товары',
        ];
    }

    public static function storeSubscription(array $data): Subscription
    {
        return self::query()->firstOrCreate($data, array_merge($data, [
            'type' => $data['type'],
            'code' => Crypt::encryptString($data['email'] . '|' . $data['type']),
        ]));
    }

    public function getTitleAttribute(): ?string
    {
        return self::getTypes()[$this->type] ?? null;
    }
}
