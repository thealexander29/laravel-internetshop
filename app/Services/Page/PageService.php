<?php

namespace App\Services\Page;

use App\Models\Page;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\DB;

class PageService extends BaseService implements PageServiceInterface
{
    private ?Page $page = null;
    private PageDataService $pageDataService;

    public function __construct(?Page $page = null, ?PageDataService $pageDataService = null)
    {
        if ($page) {
            $this->initFromPage($page, $pageDataService);
            return;
        }
        if ($pageDataService === null) {
            $pageDataService = new PageDataService();
        }
        $this->initFromPageDataService($pageDataService);
    }

    private function initFromPage(Page $page, ?PageDataService $pageDataService = null): void
    {
        if ($pageDataService) {
            $this->setDefaultData($page, $pageDataService);
        } else {
            $pageDataService = new PageDataService($this->getDataFromPage($page));
        }
        $this->initFromPageDataService($pageDataService);
        $this->setPage($page);
    }

    private function setDefaultData(Page $page, PageDataService $pageDataService): void
    {
        if ($pageDataService->getBackgroundImageUrl() === null && $page->background_image) {
            $pageDataService->setBackgroundImageUrl($page->background_image);
        }
    }

    private function getDataFromPage(Page $page): array
    {
        return [
            'title'                => $page->title,
            'code'                 => $page->code,
            'background_image_url' => $page->background_image,
            'parent_id'            => $page->parent_id,
            'content'              => $page->content,
        ];
    }

    private function initFromPageDataService(PageDataService $pageDataService): void
    {
        $this->setPageDataService($pageDataService);
    }

    private function setPageDataService(PageDataService $pageDataService): void
    {
        $this->pageDataService = $pageDataService;
    }

    private function getPage(): ?Page
    {
        return $this->page;
    }

    private function setPage(Page $page): void
    {
        $this->page = $page;
    }

    private function getPageDataService(): PageDataService
    {
        return $this->pageDataService;
    }

    private function getPageFormData(): array
    {
        $pageDataService = $this->getPageDataService();
        return [
            'title'            => $pageDataService->getTitle(),
            'code'             => $pageDataService->getCode(),
            'background_image' => $pageDataService->getBackgroundImageUrl(),
            'parent_id'        => $pageDataService->getParentId(),
            'content'          => $pageDataService->getContent(),
        ];
    }

    public function storePage(): Page|false
    {
        try {
            DB::beginTransaction();
            $this->prepareBackgroundImage();
            $page = Page::query()->create($this->getPageFormData());
            if ($page) {
                $this->setPage($page);
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $page;
    }

    private function prepareBackgroundImage(): void
    {
        $pageDataService = $this->getPageDataService();
        $backgroundImage = $pageDataService->getBackgroundImage();
        if (empty($backgroundImage)) {
            if ($pageDataService->getBackgroundImageClear()) {
                $pageDataService->clearBackgroundImageUrl();
            }
            return;
        }
        $backgroundImageUrl = $this->putImageToStorage($backgroundImage);
        $pageDataService->setBackgroundImageUrl($backgroundImageUrl);
    }

    public function updatePage(): Page
    {
        $page = $this->getPage();
        try {
            DB::beginTransaction();
            $this->prepareBackgroundImage();
            $this->syncPage();
            $page->update($this->getPageFormData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $page;
        }
        return $page;
    }

    private function syncPage(): void
    {
        $this->syncPageImage();
    }

    private function syncPageImage(): void
    {
        $page = $this->getPage();
        $pageDataService = $this->getPageDataService();
        if ($page->background_image && $pageDataService->getBackgroundImageUrl() !== $page->background_image) {
            $this->deleteImageFromStorage($page->background_image);
        }
    }

    public function deletePage(): bool
    {
        $page = $this->getPage();
        try {
            DB::beginTransaction();
            $page->delete();
            $this->deletePageImage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    private function deletePageImage(): void
    {
        $page = $this->getPage();
        if ($page->background_image) {
            $this->deleteImageFromStorage($page->background_image);
        }
    }

    public function getPageByCode(string $code): Page
    {
        return Page::query()->where([
            ['code', $code],
        ])->firstOrFail();
    }
}
