<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends AbstractFilter
{
    const CATEGORIES = 'categories';
    const COLORS = 'colors';
    const PRICES = 'prices';
    const TAGS = 'tags';
    const ACTIVE = 'active';
    const ACTIVE_VALUE = 1;

    protected function getCallbacks(): array
    {
        return [
            self::CATEGORIES => [$this, self::CATEGORIES],
            self::COLORS     => [$this, self::COLORS],
            self::PRICES     => [$this, self::PRICES],
            self::TAGS       => [$this, self::TAGS],
        ];
    }

    public function categories(Builder $builder, $value): void
    {
        $builder->whereIn('category_id', $value);
    }

    public function colors(Builder $builder, $value): void
    {
        $builder->whereHas('colors', function (Builder $b) use ($value) {
            $b->whereIn('color_id', $value);
        });
    }

    public function prices(Builder $builder, $value): void
    {
        $builder->whereBetween('price', $value);
    }

    public function tags(Builder $builder, $value): void
    {
        $builder->whereHas('tags', function (Builder $b) use ($value) {
            $b->whereIn('tag_id', $value);
        });
    }

    protected function before(Builder $builder): void
    {
        $builder->where(self::ACTIVE, self::ACTIVE_VALUE);
    }
}
