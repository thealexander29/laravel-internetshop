<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class AbstractFilter implements FilterInterface
{
    private array $queryParams;

    public function __construct(array $queryParams)
    {
        $this->queryParams = $queryParams;
    }

    abstract protected function getCallbacks(): array;

    public function intervals(Builder $builder, array $values, string $key): void
    {
        if (empty($values[0]) === false || empty($values[1]) === false) {
            $builder->whereBetween($key, [
                $values[0] ?? PHP_INT_MIN,
                $values[1] ?? PHP_INT_MAX,
            ]);
        }
    }

    public function boolean(Builder $builder, bool $value, string $key): void
    {
        if ($value) {
            $builder->where($key, 1);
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
