<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait WithTree
{
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class);
    }

    public function getParent(): ?Model
    {
        $service = method_exists($this, 'getService') ? $this->getService() : null;
        return $service?->getParent($this);
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function activeChildren(): ?HasMany
    {
        $service = method_exists($this, 'getService') ? $this->getService() : null;
        if ($service === null) {
            return null;
        }
        list($sort, $order) = $service->getDefaultSort();
        return $this->hasMany(self::class, 'parent_id')->orderBy($sort, $order)->where([
            $this->getEmptyService()->getIsActiveCondition(),
        ]);
    }

    public function getActiveChildren(): ?Collection
    {
        $service = method_exists($this, 'getService') ? $this->getService() : null;
        return $service?->getActiveChildren($this);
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
