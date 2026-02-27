<?php

namespace App\Models\Traits;

use App\Http\Filters\FilterInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Config;

trait WithFilterData
{
    const PAGINATION_CONFIG_NAME = 'base';
    const DEFAULT_PAGE = 1;
    const DEFAULT_PAGE_SIZE = 10;
    const DEFAULT_SORT = 'id';
    const DEFAULT_ORDER = 'asc';

    public function scopeFilter(Builder $builder, FilterInterface $filter): Builder
    {
        $filter->apply($builder);
        return $builder;
    }

    public static function getData(FormRequest $request): array
    {
        $data = $request->validated();
        return array_merge($data, [
            'page'     => self::getPage($data),
            'per_page' => self::getPageSize($data),
            'sort'     => self::getSort($data),
            'order'    => self::getOrder($data),
        ]);
    }

    public static function getByData(array $data, bool $withFilter = false): LengthAwarePaginator
    {
        $page = self::getPage($data);
        $perPage = self::getPageSize($data);
        $sort = self::getSort($data);
        $order = self::getOrder($data);
        try {
            $query = self::query()->orderBy($sort, $order);
            if ($withFilter && method_exists(self::class, 'getFilter')) {
                $filter = self::getFilter($data);
                $query->filter($filter);
            }
            return $query->paginate($perPage, page: $page);
        } catch (\Exception $exception) {
            redirect()->route(self::ENTITY_NAME . '.index')->send();
            return new LengthAwarePaginator(collect(), 0, self::getDefaultPageSize());
        }
    }

    private static function getPage(array $data): int
    {
        return isset($data['page']) && $data['page'] > 0 ? (int)($data['page']) : self::getDefaultPage();
    }

    private static function getPageSize(array $data): int
    {
        return isset($data['per_page']) && $data['per_page'] > 0
            ? (int)($data['per_page'])
            : self::getDefaultPageSize();
    }

    private static function getSort(array $data): string
    {
        return $data['sort'] ?? self::getDefaultSort();
    }

    private static function getOrder(array $data): string
    {
        return isset($data['order']) && in_array(strtolower($data['order']), ['asc', 'desc'])
            ? $data['order']
            : self::getDefaultOrder();
    }

    private static function getDefaultPage(): int
    {
        $config = Config::get(self::PAGINATION_CONFIG_NAME) ?? [];
        return $config['admin_default_page'] ?? self::DEFAULT_PAGE;
    }

    private static function getDefaultPageSize(): int
    {
        $config = Config::get(self::PAGINATION_CONFIG_NAME) ?? [];
        return $config['admin_default_page_size'] ?? self::DEFAULT_PAGE_SIZE;
    }

    private static function getDefaultSort(): string
    {
        $config = Config::get(self::PAGINATION_CONFIG_NAME) ?? [];
        return $config['admin_default_sort'] ?? self::DEFAULT_SORT;
    }

    private static function getDefaultOrder(): string
    {
        $config = Config::get(self::PAGINATION_CONFIG_NAME) ?? [];
        return $config['admin_default_order'] ?? self::DEFAULT_ORDER;
    }
}
