<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class PageFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'code',
        'parents',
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

    protected function code(Builder $builder, string $value): void
    {
        $this->string($builder, $value, 'code');
    }

    protected function parents(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'parent_id');
    }
}
