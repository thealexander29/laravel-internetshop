<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class AbstractFilter implements FilterInterface
{
    private const BOOLEAN_VALUE = 1;
    private const DATE_MIN = '1970-01-01 00:00:00';
    private const DATE_MAX = '2099-12-31 23:59:59';
    private const TIME_MIN = '00:00:00';
    private const TIME_MAX = '23:59:59';
    private array $queryParams;

    public function __construct(array $queryParams)
    {
        $this->queryParams = $queryParams;
    }

    abstract protected function getCallbacks(): array;

    protected function string(Builder $builder, string $value, string $key): void
    {
        if (empty($value)) {
            return;
        }
        $builder->where($key, $value);
    }

    protected function stringLike(Builder $builder, string $value, string $key): void
    {
        if (empty($value)) {
            return;
        }
        $builder->where($key, 'like', "%{$value}%");
    }

    protected function enum(Builder $builder, array $values, string $key): void
    {
        $builder->whereIn($key, $values);
    }

    protected function interval(Builder $builder, array $values, string $key): void
    {
        if (isset($values[0]) || isset($values[1])) {
            $builder->whereBetween($key, [
                $values[0] ?? PHP_INT_MIN,
                $values[1] ?? PHP_INT_MAX,
            ]);
        }
    }

    protected function boolean(Builder $builder, bool $value, string $key): void
    {
        if ($value) {
            $builder->where($key, self::BOOLEAN_VALUE);
        }
    }

    protected function entity(Builder $builder, array $values, string $key): void
    {
        $builder->whereIn($key, $values);
    }

    protected function entities(Builder $builder, array $values, string $key, string $entitiesName): void
    {
        $builder->whereHas($entitiesName, function (Builder $b) use ($key, $values) {
            $b->whereIn($key, $values);
        });
    }

    protected function dateInterval(Builder $builder, array $values, string $key): void
    {
        if (isset($values[0]) || isset($values[1])) {
            $builder->whereBetween($key, [
                $values[0] ? $values[0] . ' ' . self::TIME_MIN : self::DATE_MIN,
                $values[1] ? $values[1] . ' ' . self::TIME_MAX : self::DATE_MAX,
            ]);
        }
    }

    public function apply(Builder $builder): void
    {
        $this->before($builder);
        foreach ($this->getCallbacks() as $name => $callback) {
            if (isset($this->queryParams[$name])) {
                call_user_func($callback, $builder, $this->queryParams[$name]);
            }
        }
    }

    protected function before(Builder $builder): void {}
}
