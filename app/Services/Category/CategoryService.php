<?php

namespace App\Services\Category;

use App\Models\Category;
use App\Services\Banner\BannerService;
use App\Services\BaseService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CategoryService extends BaseService implements CategoryServiceInterface
{
    const REDIS_KEY = 'categories';
    private ?Category $category = null;
    private CategoryDataService $categoryDataService;

    public function __construct(?Category $category = null, ?CategoryDataService $categoryDataService = null)
    {
        if ($category) {
            $this->initFromCategory($category, $categoryDataService);
            return;
        }
        if ($categoryDataService === null) {
            $categoryDataService = new CategoryDataService();
        }
        $this->initFromCategoryDataService($categoryDataService);
    }

    private function initFromCategory(Category $category, ?CategoryDataService $categoryDataService = null): void
    {
        if ($categoryDataService) {
            $this->setDefaultData($category, $categoryDataService);
        } else {
            $categoryDataService = new CategoryDataService($this->getDataFromCategory($category));
        }
        $this->initFromCategoryDataService($categoryDataService);
        $this->setCategory($category);
    }

    private function setDefaultData(Category $category, CategoryDataService $categoryDataService): void
    {
        if ($categoryDataService->getPreviewImageUrl() === null && $category->preview_image) {
            $categoryDataService->setPreviewImageUrl($category->preview_image);
        }
        if ($categoryDataService->getBackgroundImageUrl() === null && $category->background_image) {
            $categoryDataService->setBackgroundImageUrl($category->background_image);
        }
    }

    private function getDataFromCategory(Category $category): array
    {
        return [
            'title'                => $category->title,
            'code'                 => $category->code,
            'preview_image_url'    => $category->preview_image,
            'background_image_url' => $category->background_image,
            'active'               => $category->active,
            'sort'                 => $category->sort,
            'parent_id'            => $category->parent_id,
        ];
    }

    private function initFromCategoryDataService(CategoryDataService $categoryDataService): void
    {
        $this->setCategoryDataService($categoryDataService);
    }

    private function setCategoryDataService(CategoryDataService $categoryDataService): void
    {
        $this->categoryDataService = $categoryDataService;
    }

    private function getCategory(): ?Category
    {
        return $this->category;
    }

    private function setCategory(Category $category): void
    {
        $this->category = $category;
    }

    private function getCategoryDataService(): CategoryDataService
    {
        return $this->categoryDataService;
    }

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    private function getShowByIdCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":show_by_id:{$id}";
    }

    private function getShowByCodeCacheKey(string $code): string
    {
        return self::REDIS_KEY . ":show_by_code:{$code}";
    }

    private function getProductsCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":products:{$id}";
    }

    private function getBannersCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":banners:{$id}";
    }

    private function getParentCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":parent:{$id}";
    }

    private function getChildrenCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":children:{$id}";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    protected function refreshShow(Category $category): void
    {
        $this->refreshShowById($category->id);
        $this->refreshShowByCode($category->code);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getShowByIdCacheKey($id));
        Cache::forget($this->getProductsCacheKey($id));
        Cache::forget($this->getBannersCacheKey($id));
        Cache::forget($this->getParentCacheKey($id));
        Cache::forget($this->getChildrenCacheKey($id));
    }

    private function refreshShowByCode(string $code): void
    {
        Cache::forget($this->getShowByCodeCacheKey($code));
    }

    protected function getIndexRelations(): array
    {
        return [
            ['service' => $this],
            ['service' => new ProductService()],
            ['service' => new BannerService()],
        ];
    }

    protected function getShowRelations(Model $model): array
    {
        return [
            ['service' => new ProductService(), 'models' => $model->products],
            ['service' => $this,                'model'  => $model->parent],
            ['service' => $this,                'models' => $model->activeChildren],
        ];
    }

    private function getCategoryFormData(): array
    {
        $categoryDataService = $this->getCategoryDataService();
        return [
            'title'            => $categoryDataService->getTitle(),
            'code'             => $categoryDataService->getCode(),
            'preview_image'    => $categoryDataService->getPreviewImageUrl(),
            'background_image' => $categoryDataService->getBackgroundImageUrl(),
            'active'           => $categoryDataService->getActive() ?? false,
            'sort'             => $categoryDataService->getSort() ?? 0,
            'parent_id'        => $categoryDataService->getParentId(),
        ];
    }

    public function storeCategory(): Category|false
    {
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
            $this->prepareBackgroundImage();
            $category = Category::query()->create($this->getCategoryFormData());
            if (empty($category)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setCategory($category);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($category->id);
        $this->refreshShowByCode($category->code);
        $relationsAfter = $this->getRelations($category);
        $this->refreshRelations($relationsAfter);
        return $category;
    }

    private function preparePreviewImage(): void
    {
        $categoryDataService = $this->getCategoryDataService();
        $previewImage = $categoryDataService->getPreviewImage();
        if (empty($previewImage)) {
            if ($categoryDataService->getPreviewImageClear()) {
                $categoryDataService->clearPreviewImageUrl();
            }
            return;
        }
        $previewImageUrl = $this->putImageToStorage($previewImage);
        $categoryDataService->setPreviewImageUrl($previewImageUrl);
    }

    private function prepareBackgroundImage(): void
    {
        $categoryDataService = $this->getCategoryDataService();
        $backgroundImage = $categoryDataService->getBackgroundImage();
        if (empty($backgroundImage)) {
            if ($categoryDataService->getBackgroundImageClear()) {
                $categoryDataService->clearBackgroundImageUrl();
            }
            return;
        }
        $backgroundImageUrl = $this->putImageToStorage($backgroundImage);
        $categoryDataService->setBackgroundImageUrl($backgroundImageUrl);
    }

    public function updateCategory(): bool
    {
        $category = $this->getCategory();
        $relationsBefore = $this->getRelations($category);
        $codeBefore = $category->code;
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
            $this->prepareBackgroundImage();
            $this->syncCategory();
            if ($category->update($this->getCategoryFormData()) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($category->id);
        $this->refreshShowByCode($codeBefore);
        $this->refreshRelations($relationsBefore);
        $category = $category->fresh();
        $this->refreshShowByCode($category->code);
        $relationsAfter = $this->getRelations($category);
        $this->refreshRelations($relationsAfter);
        return true;
    }

    private function syncCategory(): void
    {
        $this->syncCategoryImage();
    }

    private function syncCategoryImage(): void
    {
        $category = $this->getCategory();
        $categoryDataService = $this->getCategoryDataService();
        if ($category->preview_image && $categoryDataService->getPreviewImageUrl() !== $category->preview_image) {
            $this->deleteImageFromStorage($category->preview_image);
        }
        if ($category->background_image && $categoryDataService->getBackgroundImageUrl() !== $category->background_image) {
            $this->deleteImageFromStorage($category->background_image);
        }
    }

    public function deleteCategory(): bool
    {
        $category = $this->getCategory();
        $relationsBefore = $this->getRelations($category);
        $idBefore = $category->id;
        $codeBefore = $category->code;
        try {
            DB::beginTransaction();
            if ($category->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            $this->deleteCategoryImage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($idBefore);
        $this->refreshShowByCode($codeBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    private function deleteCategoryImage(): void
    {
        $category = $this->getCategory();
        if ($category->preview_image) {
            $this->deleteImageFromStorage($category->preview_image);
        }
        if ($category->background_image) {
            $this->deleteImageFromStorage($category->background_image);
        }
    }

    public function getMainCategories(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return $this->loadMainCategories();
        });
    }

    protected function loadMainCategories(): Collection
    {
        list($sort, $order) = $this->getDefaultSort();
        return Category::query()->orderBy($sort, $order)->whereNull('parent_id')->where([
            $this->getIsActiveCondition(),
        ])->get();
    }

    public function getMainCategoryIds(): array
    {
        $mainCategoryIds = [];
        foreach ($this->getMainCategories() as $category) {
            $mainCategoryIds[] = $category->id;
        }
        return $mainCategoryIds;
    }

    public function getSecondLevelCategories(): Collection
    {
        $mainCategoryIds = $this->getMainCategoryIds();
        list($sort, $order) = $this->getDefaultSort();
        return Category::query()->orderBy($sort, $order)->whereIn('parent_id', $mainCategoryIds)->where([
            $this->getIsActiveCondition(),
        ])->get();
    }

    public function getCategoryById(int $id): ?Category
    {
        return Cache::remember(
            $this->getShowByIdCacheKey($id),
            $this->getDefaultTtl(),
            function () use ($id) {
                return $this->loadCategoryById($id);
            }
        );
    }

    private function loadCategoryById(int $id): ?Category
    {
        return Category::query()->where([
            $this->getIsActiveCondition(),
        ])->find($id);
    }

    public function getCategoryByCode(string $code): Category
    {
        return Cache::remember(
            $this->getShowByCodeCacheKey($code),
            $this->getDefaultTtl(),
            function () use ($code) {
                return $this->loadCategoryByCode($code);
            }
        );
    }

    protected function loadCategoryByCode(string $code): Category
    {
        return Category::query()->where([
            ['code', $code],
            $this->getIsActiveCondition(),
        ])->firstOrFail();
    }

    public function getActiveProducts(Category $category): Collection
    {
        return Cache::remember(
            $this->getProductsCacheKey($category->id),
            $this->getDefaultTtl(),
            function () use ($category) {
                return $category->activeProducts;
            }
        );
    }

    public function getBanners(Category $category): Collection
    {
        return Cache::remember(
            $this->getBannersCacheKey($category->id),
            $this->getDefaultTtl(),
            function () use ($category) {
                return $category->banners;
            }
        );
    }

    public function getParent(Category $category): ?Category
    {
        return Cache::remember(
            $this->getParentCacheKey($category->id),
            $this->getDefaultTtl(),
            function () use ($category) {
                return $category->parent;
            }
        );
    }

    public function getActiveChildren(Category $category): Collection
    {
        return Cache::remember(
            $this->getChildrenCacheKey($category->id),
            $this->getDefaultTtl(),
            function () use ($category) {
                return $category->activeChildren;
            }
        );
    }
}
