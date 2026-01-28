<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class MenuFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'url',
        'types',
        'parents',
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

    protected function url(Builder $builder, string $value): void
    {
        $this->string($builder, $value, 'url');
    }

    protected function types(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'type');
    }

    protected function parents(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'parent_id');
    }
}
