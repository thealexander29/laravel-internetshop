<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductReviewFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'active',
        'ratings',
        'products',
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

    protected function ratings(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'rating');
    }

    protected function products(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'product_id');
    }
}
