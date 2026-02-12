<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class MailFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'title',
        'types',
        'send_at',
        'sent_at',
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

    protected function types(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'type');
    }

    protected function send_at(Builder $builder, array $values): void
    {
        $this->dateInterval($builder, $values, 'send_at');
    }

    protected function sent_at(Builder $builder, array $values): void
    {
        $this->dateInterval($builder, $values, 'sent_at');
    }
}
