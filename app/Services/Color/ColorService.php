<?php

namespace App\Services\Color;

use App\Models\Color;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ColorService extends BaseService implements ColorServiceInterface
{
    private const REDIS_KEY = 'color';
    private ?Color $color = null;

    public function __construct(?Color $color = null)
    {
        if ($color) {
            $this->setColor($color);
        }
    }

    private function getColor(): ?Color
    {
        return $this->color;
    }

    private function setColor(Color $color): void
    {
        $this->color = $color;
    }

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    private function getRelations(Color $color): array
    {
        return [
            ['service' => new ProductService(), 'models' => $color->products],
        ];
    }

    public function storeColor(array $data): Color|false
    {
        try {
            DB::beginTransaction();
            $color = Color::query()->create($data);
            if (empty($color)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $relationsAfter = $this->getRelations($color);
        $this->refreshRelations($relationsAfter);
        return $color;
    }

    public function updateColor(array $data): bool
    {
        $color = $this->getColor();
        $relationsBefore = $this->getRelations($color);
        try {
            DB::beginTransaction();
            if ($color->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshRelations($relationsBefore);
        $color = $color->fresh();
        $relationsAfter = $this->getRelations($color);
        $this->refreshRelations($relationsAfter);
        return true;
    }

    public function deleteColor(): bool
    {
        $color = $this->getColor();
        $relationsBefore = $this->getRelations($color);
        try {
            DB::beginTransaction();
            if ($color->delete() === false) {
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

    public function getColors(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return $this->loadColors();
        });
    }

    protected function loadColors(): Collection
    {
        return Color::all();
    }
}
