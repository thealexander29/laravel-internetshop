<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class OrderFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'user_id',
        'shippings',
        'payments',
        'statuses',
        'payment_statuses',
        'totals',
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

    protected function user_id(Builder $builder, string $value): void
    {
        $this->string($builder, $value, 'user_id');
    }

    protected function shippings(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'shipping_id');
    }

    protected function payments(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'payment_id');
    }

    protected function statuses(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'status');
    }

    protected function payment_statuses(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'payment_status');
    }

    protected function totals(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'total');
    }
}
