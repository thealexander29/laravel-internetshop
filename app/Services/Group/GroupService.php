<?php

namespace App\Services\Group;

use App\Models\Group;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class GroupService extends BaseService implements GroupServiceInterface
{
    const REDIS_KEY = 'groups';
    private ?Group $group = null;

    public function __construct(?Group $group = null)
    {
        if ($group) {
            $this->setGroup($group);
        }
    }

    private function getGroup(): ?Group
    {
        return $this->group;
    }

    private function setGroup(Group $group): void
    {
        $this->group = $group;
    }

    private function getProductsCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":products:{$id}";
    }

    protected function refreshShow(Group $group): void
    {
        $this->refreshShowById($group->id);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getProductsCacheKey($id));
    }

    protected function getIndexRelations(): array
    {
        return [
            ['service' => new ProductService()],
        ];
    }

    protected function getShowRelations(Model $model): array
    {
        return [
            ['service' => new ProductService(), 'models' => $model->products],
        ];
    }

    public function storeGroup(array $data): Group|false
    {
        try {
            DB::beginTransaction();
            $group = Group::query()->create($data);
            if (empty($group)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshShowById($group->id);
        $relationsAfter = $this->getRelations($group);
        $this->refreshRelations($relationsAfter);
        return $group;
    }

    public function updateGroup(array $data): bool
    {
        $group = $this->getGroup();
        $relationsBefore = $this->getRelations($group);
        try {
            DB::beginTransaction();
            if ($group->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshShowById($group->id);
        $this->refreshRelations($relationsBefore);
        $group = $group->fresh();
        $relationsAfter = $this->getRelations($group);
        $this->refreshRelations($relationsAfter);
        return true;
    }

    public function deleteGroup(): bool
    {
        $group = $this->getGroup();
        $relationsBefore = $this->getRelations($group);
        $idBefore = $group->id;
        try {
            DB::beginTransaction();
            if ($group->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshShowById($idBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    public function getActiveProducts(Group $group): Collection
    {
        return Cache::remember(
            $this->getProductsCacheKey($group->id),
            $this->getDefaultTtl(),
            function () use ($group) {
                return $group->activeProducts;
            }
        );
    }
}
