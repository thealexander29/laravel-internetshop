<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class EntityFilter extends AbstractFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'active',
    ];

    protected function getCallbacks(): array
    {
        $callbacks = [];
        foreach (self::FILTER_CALLBACK_NAMES as $callbackName) {
            $callbacks[$callbackName] = [$this, $callbackName];
        }
        return $callbacks;
    }

    public function id(Builder $builder, string $value): void
    {
        if (empty($value)) {
            return;
        }
        $builder->where('id', $value);
    }

    public function title(Builder $builder, string $value): void
    {
        if (empty($value)) {
            return;
        }
        $builder->where('title', 'like', "%{$value}%");
    }

    public function active(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'active');
    }
}
