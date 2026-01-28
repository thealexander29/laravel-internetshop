<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class BannerFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'products',
        'categories',
        'types',
        'active',
        'sorts',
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

    protected function products(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'product_id');
    }

    protected function categories(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'category_id');
    }

    protected function types(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'type');
    }
}
