<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class SubscriptionFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'email',
        'subscription_types',
        'created_at',
        'updated_at',
    ];

    protected function getCallbacks(): array
    {
        $callbacks = [];
        foreach (self::FILTER_CALLBACK_NAMES as $callbackName) {
            $callbacks[$callbackName] = [$this, $callbackName];
        }
        return $callbacks;
    }

    protected function email(Builder $builder, string $value): void
    {
        $this->stringLike($builder, $value, 'email');
    }

    protected function subscription_types(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'subscription_type_id');
    }
}
