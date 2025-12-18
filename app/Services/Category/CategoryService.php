<?php

namespace App\Services\Category;

use App\Models\Category;
use App\Services\BaseService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CategoryService extends BaseService implements CategoryServiceInterface
{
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
            if ($category) {
                $this->setCategory($category);
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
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

    public function updateCategory(): Category
    {
        $category = $this->getCategory();
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
            $this->prepareBackgroundImage();
            $this->syncCategory();
            $category->update($this->getCategoryFormData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $category;
        }
        return $category;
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
        try {
            DB::beginTransaction();
            $category->delete();
            $this->deleteCategoryImage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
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
        list($sort, $order) = $this->getDefaultSort();
        return Category::query()->orderBy($sort, $order)->whereNull('parent_id')->where([
            self::getIsActiveCondition(),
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
            self::getIsActiveCondition(),
        ])->get();
    }

    public function getCategoryByCode(string $code): Category
    {
        list($sort, $order) = $this->getDefaultSort();
        return Category::query()->orderBy($sort, $order)->where([
            ['code', $code],
            self::getIsActiveCondition(),
        ])->firstOrFail();
    }
}
