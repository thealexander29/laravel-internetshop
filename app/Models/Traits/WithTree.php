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
        return $this->hasMany(self::class, 'parent_id');
    }

    public function activeChildren(): HasMany
    {
        $baseService = new BaseService();
        list($sort, $order) = $baseService->getDefaultSort();
        return $this->hasMany(self::class, 'parent_id')->orderBy($sort, $order)->where([
            BaseService::getIsActiveCondition(),
        ]);
    }

    public function getAllActiveIdsAttribute(): array
    {
        $ids = [$this->id];
        foreach ($this->activeChildren as $child) {
            $ids = array_merge($ids, $child->allActiveIds);
        }
        return $ids;
    }

    public function getAllActiveChildrenAttribute(): Collection
    {
        $children = $this->activeChildren;
        foreach ($this->activeChildren as $child) {
            $children = $children->merge($child->allActiveChildren);
        }
        return $children;
    }
}
