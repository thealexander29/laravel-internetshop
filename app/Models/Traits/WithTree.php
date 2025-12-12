<?php

namespace App\Models\Traits;

use App\Services\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait WithTree
{
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class);
    }

    public function children(): HasMany
    {
        $baseService = new BaseService();
        list($sort, $order) = $baseService->getDefaultSort();
        return $this->hasMany(self::class, 'parent_id')->orderBy($sort, $order)->where([
            BaseService::getIsActiveCondition(),
        ]);
    }

    public function getAllIdsAttribute(): array
    {
        $ids = [$this->id];
        foreach ($this->children as $child) {
            $ids = array_merge($ids, $child->allIds);
        }
        return $ids;
    }

    public function getAllChildrenAttribute(): Collection
    {
        $children = $this->children;
        foreach ($this->children as $child) {
            $children = $children->merge($child->allChildren);
        }
        return $children;
    }
}
