<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class SubscriptionFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'email',
        'types',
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

    protected function types(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'type');
    }
}
