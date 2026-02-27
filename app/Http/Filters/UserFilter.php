<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class UserFilter extends EntityFilter
{
    const FILTER_CALLBACK_NAMES = [
        'id',
        'name',
        'surname',
        'patronymic',
        'email',
        'roles',
        'balances',
        'created_at',
        'updated_at',
        'email_verified_at',
    ];

    protected function getCallbacks(): array
    {
        $callbacks = [];
        foreach (self::FILTER_CALLBACK_NAMES as $callbackName) {
            $callbacks[$callbackName] = [$this, $callbackName];
        }
        return $callbacks;
    }

    protected function name(Builder $builder, string $value): void
    {
        $this->stringLike($builder, $value, 'name');
    }

    protected function surname(Builder $builder, string $value): void
    {
        $this->stringLike($builder, $value, 'surname');
    }

    protected function patronymic(Builder $builder, string $value): void
    {
        $this->stringLike($builder, $value, 'patronymic');
    }

    protected function email(Builder $builder, string $value): void
    {
        $this->stringLike($builder, $value, 'email');
    }

    protected function roles(Builder $builder, array $values): void
    {
        $this->enum($builder, $values, 'role');
    }

    protected function balances(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'balance');
    }

    protected function email_verified_at(Builder $builder, array $values): void
    {
        $this->dateInterval($builder, $values, 'email_verified_at');
    }
}
