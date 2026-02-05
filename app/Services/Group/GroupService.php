<?php

namespace App\Services\Group;

use App\Models\Group;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GroupService extends BaseService implements GroupServiceInterface
{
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
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $relationsAfter = $this->getRelations($group);
        $this->refreshRelations($relationsAfter);
        return $group;
    }

    public function updateGroup(array $data): Group
    {
        $group = $this->getGroup();
        $relationsBefore = $this->getRelations($group);
        try {
            DB::beginTransaction();
            $group->update($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $group;
        }
        $this->refreshRelations($relationsBefore);
        $group = Group::query()->find($group->id);
        $relationsAfter = $this->getRelations($group);
        $this->refreshRelations($relationsAfter);
        return $group;
    }

    public function deleteGroup(): bool
    {
        $group = $this->getGroup();
        $relationsBefore = $this->getRelations($group);
        try {
            DB::beginTransaction();
            $group->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshRelations($relationsBefore);
        return true;
    }
}
