<?php

namespace App\Http\Filters\API;

use App\Http\Filters\AbstractFilter;
use App\Models\Category;
use App\Services\Category\CategoryService;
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
        $this->entity($builder, $this->prepareCategoryValues($values), 'category_id');
    }

    protected function prepareCategoryValues(array $values): array
    {
        $allValues = [];
        $categoryService = new CategoryService();
        foreach ($values as $value) {
            $categoryId = (int)$value;
            if (empty($categoryId)) {
                continue;
            }
            $category = $categoryService->getCategoryById($categoryId);
            if (empty($category)) {
                continue;
            }
            $allValues = array_merge($allValues, $category->getAllActiveIds());
        }
        return array_unique($allValues);
    }

    protected function colors(Builder $builder, array $values): void
    {
        $this->entities($builder, $values, 'color_id', 'colors');
    }

    protected function prices(Builder $builder, array $values): void
    {
        $this->interval($builder, $values, 'price');
    }

    protected function tags(Builder $builder, array $values): void
    {
        $this->entities($builder, $values, 'tag_id', 'tags');
    }

    protected function new(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'new');
    }

    protected function hit(Builder $builder, bool $value): void
    {
        $this->boolean($builder, $value, 'hit');
    }

    protected function sale(Builder $builder, bool $value): void
    {
        if ($value) {
            $builder->whereColumn('old_price', '>', 'price');
        }
    }

    protected function available(Builder $builder, bool $value): void
    {
        if ($value) {
            $builder->where('count', '>', 0);
        }
    }

    protected function before(Builder $builder): void
    {
        $productService = new ProductService();
        $builder->where([
            $productService->getIsActiveCondition(),
        ]);
    }
}
