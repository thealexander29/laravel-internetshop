<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class EntityFilter extends AbstractFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'active',
        'sorts',
        'created_at',
        'updated_at',
    ];

    protected function id(Builder $builder, string $value): void
    {
        $this->string($builder, $value, 'id');
    }

    protected function title(Builder $builder, string $value): void
    {
        $this->stringLike($builder, $value, 'title');
    }

    protected function active(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'active');
    }

    protected function sorts(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'sort');
    }

    protected function created_at(Builder $builder, array $values): void
    {
        $this->dateInterval($builder, $values, 'created_at');
    }

    protected function updated_at(Builder $builder, array $values): void
    {
        $this->dateInterval($builder, $values, 'updated_at');
    }
}
