<?php

namespace App\Http\Filters;

use App\Models\Category;
use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends AbstractFilter
{
    const FILTER_CALLBACK_NAMES = [
        'keyword',
        'categories',
        'colors',
        'prices',
        'tags',
        'new',
        'hit',
        'sale',
        'available',
    ];

    protected function getCallbacks(): array
    {
        $callbacks = [];
        foreach (self::FILTER_CALLBACK_NAMES as $callbackName) {
            $callbacks[$callbackName] = [$this, $callbackName];
        }
        return $callbacks;
    }

    public function keyword(Builder $builder, string $value): void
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

    public function categories(Builder $builder, array $values): void
    {
        $builder->whereIn('category_id', $this->prepareCategoryValues($values));
    }

    private function prepareCategoryValues(array $values): array
    {
        $allValues = [];
        foreach ($values as $value) {
            $category = Category::query()->find($value);
            $allValues = array_merge($allValues, $category->allIds);
        }
        return array_unique($allValues);
    }

    public function colors(Builder $builder, array $values): void
    {
        $builder->whereHas('colors', function (Builder $b) use ($values) {
            $b->whereIn('color_id', $values);
        });
    }

    public function prices(Builder $builder, array $values): void
    {
        $builder->whereBetween('price', $values);
    }

    public function tags(Builder $builder, array $values): void
    {
        $builder->whereHas('tags', function (Builder $b) use ($values) {
            $b->whereIn('tag_id', $values);
        });
    }

    public function new(Builder $builder, bool $value): void
    {
        if ($value) {
            $builder->where('new', 1);
        }
    }

    public function hit(Builder $builder, bool $value): void
    {
        if ($value) {
            $builder->where('hit', 1);
        }
    }

    public function sale(Builder $builder, bool $value): void
    {
        if ($value) {
            $builder->where('old_price', '>', 'price');
        }
    }

    public function available(Builder $builder, bool $value): void
    {
        if ($value) {
            $builder->where('count', '>', 0);
        }
    }

    protected function before(Builder $builder): void
    {
        $builder->where([
            ProductService::getIsActiveCondition(),
        ]);
    }
}
