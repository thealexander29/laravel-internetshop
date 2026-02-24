<?php

namespace App\Services\Color;

use App\Models\Color;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ColorService extends BaseService implements ColorServiceInterface
{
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
        $this->refreshRelations($relationsBefore);
        $color = Color::query()->find($color->id);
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
        $this->refreshRelations($relationsBefore);
        return true;
    }
}
