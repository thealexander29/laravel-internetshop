<?php

namespace App\Services\Category;

use App\Models\Category;
use App\Services\SiteTrait;
use Exception;
use Illuminate\Support\Facades\DB;

class CategoryService implements CategoryServiceInterface
{
    use SiteTrait;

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
        $this->initFromCategoryDataService(new CategoryDataService([
            'title'               => $categoryDataService?->getTitle() ?: $category->title,
            'code'                => $categoryDataService?->getCode() ?? $category->code,
            'preview_image'       => $categoryDataService?->getPreviewImage() ?? null,
            'preview_image_url'   => $categoryDataService?->getPreviewImageUrl() ?? $category->preview_image,
            'preview_image_clear' => $categoryDataService && $categoryDataService->getPreviewImageClear(),
            'active'              => $categoryDataService ? $categoryDataService->getActive() : $category->active,
            'parent_id'           => $categoryDataService?->getParentId() ?? $category->parent_id,
        ]));
        $this->setCategory($category);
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
            'title'         => $categoryDataService->getTitle(),
            'code'          => $categoryDataService->getCode(),
            'preview_image' => $categoryDataService->getPreviewImageUrl(),
            'active'        => $categoryDataService->getActive() ?? false,
            'parent_id'     => $categoryDataService->getParentId(),
        ];
    }

    public function storeCategory(): Category|false
    {
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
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

    public function updateCategory(): Category
    {
        $category = $this->getCategory();
        try {
            DB::beginTransaction();
            $this->preparePreviewImage();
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
    }
}
