<?php

namespace App\Services\Page;

use App\Models\Page;
use App\Services\BaseService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PageService extends BaseService implements PageServiceInterface
{
    const REDIS_KEY = 'pages';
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

    private function getShowByIdCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":show_by_id:{$id}";
    }

    private function getShowByCodeCacheKey(string $code): string
    {
        return self::REDIS_KEY . ":show_by_code:{$code}";
    }

    private function getParentCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":parent:{$id}";
    }

    private function getChildrenCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":children:{$id}";
    }

    protected function refreshShow(Page $page): void
    {
        $this->refreshShowById($page->id);
        $this->refreshShowByCode($page->code);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getShowByIdCacheKey($id));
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
        ];
    }

    protected function getShowRelations(Model $model): array
    {
        return [
            ['service' => $this, 'model'  => $model->parent],
            ['service' => $this, 'models' => $model->activeChildren],
        ];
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
            if (empty($page)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setPage($page);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshShowById($page->id);
        $this->refreshShowByCode($page->code);
        $relationsAfter = $this->getRelations($page);
        $this->refreshRelations($relationsAfter);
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

    public function updatePage(): bool
    {
        $page = $this->getPage();
        $relationsBefore = $this->getRelations($page);
        $codeBefore = $page->code;
        try {
            DB::beginTransaction();
            $this->prepareBackgroundImage();
            $this->syncPage();
            if ($page->update($this->getPageFormData()) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshShowById($page->id);
        $this->refreshShowByCode($codeBefore);
        $this->refreshRelations($relationsBefore);
        $page = $page->fresh();
        $this->refreshShowByCode($page->code);
        $relationsAfter = $this->getRelations($page);
        $this->refreshRelations($relationsAfter);
        return true;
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
        $relationsBefore = $this->getRelations($page);
        $idBefore = $page->id;
        $codeBefore = $page->code;
        try {
            DB::beginTransaction();
            if ($page->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            $this->deletePageImage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshShowById($idBefore);
        $this->refreshShowByCode($codeBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    private function deletePageImage(): void
    {
        $page = $this->getPage();
        if ($page->background_image) {
            $this->deleteImageFromStorage($page->background_image);
        }
    }

    public function getPageById(int $id): ?Page
    {
        return Cache::remember(
            $this->getShowByIdCacheKey($id),
            $this->getDefaultTtl(),
            function () use ($id) {
                return $this->loadPageById($id);
            }
        );
    }

    private function loadPageById(int $id): ?Page
    {
        return Page::query()->find($id);
    }

    public function getPageByCode(string $code): Page
    {
        return Cache::remember($this->getShowByCodeCacheKey($code), $this->getDefaultTtl(), function () use ($code) {
            return $this->loadPageByCode($code);
        });
    }

    protected function loadPageByCode(string $code): Page
    {
        return Page::query()->where([
            ['code', $code],
        ])->firstOrFail();
    }

    public function getParent(Page $page): ?Page
    {
        return Cache::remember(
            $this->getParentCacheKey($page->id),
            $this->getDefaultTtl(),
            function () use ($page) {
                return $page->parent;
            }
        );
    }

    public function getActiveChildren(Page $page): Collection
    {
        return Cache::remember(
            $this->getChildrenCacheKey($page->id),
            $this->getDefaultTtl(),
            function () use ($page) {
                return $page->activeChildren;
            }
        );
    }
}
