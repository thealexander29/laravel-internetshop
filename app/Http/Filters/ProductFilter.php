<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'keyword',
        'categories',
        'colors',
        'prices',
        'counts',
        'tags',
        'groups',
        'new',
        'hit',
        'active',
        'sale',
        'available',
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

    protected function keyword(Builder $builder, string $value): void
    {
        if (empty($value)) {
            return;
        }
        $builder->whereAny([
            'title',
            'description',
            'content',
            'sku',
        ], 'like', "%{$value}%");
    }

    protected function categories(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'category_id');
    }

    protected function colors(Builder $builder, array $values): void
    {
        $this->entities($builder, $values, 'color_id', 'colors');
    }

    protected function prices(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'price');
    }

    protected function counts(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'count');
    }

    protected function tags(Builder $builder, array $values): void
    {
        $this->entities($builder, $values, 'tag_id', 'tags');
    }

    protected function groups(Builder $builder, array $values): void
    {
        $this->entity($builder, $values, 'group_id');
    }

    protected function new(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'new');
    }

    protected function hit(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'hit');
    }
}
