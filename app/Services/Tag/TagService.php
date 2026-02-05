<?php

namespace App\Services\Tag;

use App\Models\Tag;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TagService extends BaseService implements TagServiceInterface
{
    private ?Tag $tag = null;

    public function __construct(?Tag $tag = null)
    {
        if ($tag) {
            $this->setTag($tag);
        }
    }

    private function getTag(): ?Tag
    {
        return $this->tag;
    }

    private function setTag(Tag $tag): void
    {
        $this->tag = $tag;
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

    public function storeTag(array $data): Tag|false
    {
        try {
            DB::beginTransaction();
            $tag = Tag::query()->create($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $relationsAfter = $this->getRelations($tag);
        $this->refreshRelations($relationsAfter);
        return $tag;
    }

    public function updateTag(array $data): Tag
    {
        $tag = $this->getTag();
        $relationsBefore = $this->getRelations($tag);
        try {
            DB::beginTransaction();
            $tag->update($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $tag;
        }
        $this->refreshRelations($relationsBefore);
        $tag = Tag::query()->find($tag->id);
        $relationsAfter = $this->getRelations($tag);
        $this->refreshRelations($relationsAfter);
        return $tag;
    }

    public function deleteTag(): bool
    {
        $tag = $this->getTag();
        $relationsBefore = $this->getRelations($tag);
        try {
            DB::beginTransaction();
            $tag->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshRelations($relationsBefore);
        return true;
    }
}
