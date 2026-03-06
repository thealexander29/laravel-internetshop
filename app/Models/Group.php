<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use App\Services\Group\GroupService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Group extends Model
{
    use HasFactory;
    use WithFilterData;

    const ENTITY_NAME = 'group';
    const AVAILABLE_SORTS = [
        'id',
        'title',
        'created_at',
        'updated_at',
    ];
    protected $table = 'groups';
    protected $guarded = false;
    private ?GroupService $groupService = null;
    private ?GroupService $emptyGroupService = null;

    public function initService(): void
    {
        $this->groupService = new GroupService($this);
    }

    public function getService(): GroupService
    {
        if ($this->groupService === null) {
            $this->initService();
        }
        return $this->groupService;
    }

    public function initEmptyService(): void
    {
        $this->emptyGroupService = new GroupService();
    }

    public function getEmptyService(): GroupService
    {
        if ($this->emptyGroupService === null) {
            $this->initEmptyService();
        }
        return $this->emptyGroupService;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where([
            $this->getEmptyService()->getIsActiveCondition(),
        ]);
    }

    public function getActiveProducts(): Collection
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getProductsCacheKey($this->id),
            $service->getDefaultTtl(),
            function () {
                return $this->activeProducts;
            }
        );
    }
}
