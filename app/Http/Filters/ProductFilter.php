<?php

namespace App\Http\Filters;

use App\Models\Category;
use App\Services\Product\ProductService;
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
        $this->intervals($builder, $values, 'price');
    }

    public function counts(Builder $builder, array $values): void
    {
        if (empty($values[0]) === false && empty($values[1]) === false) {
            $builder->whereBetween('count', $values);
        }
    }

    public function tags(Builder $builder, array $values): void
    {
        $builder->whereHas('tags', function (Builder $b) use ($values) {
            $b->whereIn('tag_id', $values);
        });
    }

    public function groups(Builder $builder, array $values): void
    {
        $builder->whereIn('group_id', $this->prepareCategoryValues($values));
    }

    public function new(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'new');
    }

    public function hit(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'hit');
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
