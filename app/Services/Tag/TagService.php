<?php

namespace App\Services\Tag;

use App\Models\Tag;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TagService extends BaseService implements TagServiceInterface
{
    private const REDIS_KEY = 'tag';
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

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    private function getRelations(Tag $tag): array
    {
        return [
            ['service' => new ProductService(), 'models' => $tag->products],
        ];
    }

    public function storeTag(array $data): Tag|false
    {
        try {
            DB::beginTransaction();
            $tag = Tag::query()->create($data);
            if (empty($tag)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $relationsAfter = $this->getRelations($tag);
        $this->refreshRelations($relationsAfter);
        return $tag;
    }

    public function updateTag(array $data): bool
    {
        $tag = $this->getTag();
        $relationsBefore = $this->getRelations($tag);
        try {
            DB::beginTransaction();
            if ($tag->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshRelations($relationsBefore);
        $tag = $tag->fresh();
        $relationsAfter = $this->getRelations($tag);
        $this->refreshRelations($relationsAfter);
        return true;
    }

    public function deleteTag(): bool
    {
        $tag = $this->getTag();
        $relationsBefore = $this->getRelations($tag);
        try {
            DB::beginTransaction();
            if ($tag->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshRelations($relationsBefore);
        return true;
    }

    public function getTags(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return $this->loadTags();
        });
    }

    protected function loadTags(): Collection
    {
        return Tag::all();
    }
}
