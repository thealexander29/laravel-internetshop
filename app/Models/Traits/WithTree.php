<?php

namespace App\Models\Traits;

use App\Services\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

trait WithTree
{
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class);
    }

    public function getParent(): ?Model
    {
        $service = method_exists($this, 'getService') ? $this->getService() : new BaseService();
        return Cache::remember(
            $service->getParentCacheKey($this?->code ?? $this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->parent;
            }
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function activeChildren(): HasMany
    {
        $service = method_exists($this, 'getService') ? $this->getService() : new BaseService();
        list($sort, $order) = $service->getDefaultSort();
        return $this->hasMany(self::class, 'parent_id')->orderBy($sort, $order)->where([
            $this->getEmptyService()->getIsActiveCondition(),
        ]);
    }

    public function getActiveChildren(): Collection
    {
        $service = method_exists($this, 'getService') ? $this->getService() : new BaseService();
        return Cache::remember(
            $service->getChildrenCacheKey($this?->code ?? $this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->activeChildren;
            }
        );
    }

    public function getAllActiveIds(): array
    {
        $ids = [$this->id];
        foreach ($this->getActiveChildren() as $child) {
            $ids = array_merge($ids, $child->getAllActiveIds());
        }
        return $ids;
    }
}
