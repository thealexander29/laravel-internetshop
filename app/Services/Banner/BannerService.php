<?php

namespace App\Services\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\BaseService;
use App\Services\Category\CategoryService;
use App\Services\Product\ProductService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BannerService extends BaseService implements BannerServiceInterface
{
    const REDIS_KEY = 'banners';
    private ?Banner $banner = null;
    private BannerDataService $bannerDataService;

    public function __construct(?Banner $banner = null, ?BannerDataService $bannerDataService = null)
    {
        if ($banner) {
            $this->initFromBanner($banner, $bannerDataService);
            return;
        }
        if ($bannerDataService === null) {
            $bannerDataService = new BannerDataService();
        }
        $this->initFromBannerDataService($bannerDataService);
    }

    private function initFromBanner(Banner $banner, ?BannerDataService $bannerDataService = null): void
    {
        if ($bannerDataService) {
            $this->setDefaultData($banner, $bannerDataService);
        } else {
            $bannerDataService = new BannerDataService($this->getDataFromBanner($banner));
        }
        $this->initFromBannerDataService($bannerDataService);
        $this->setBanner($banner);
    }

    private function setDefaultData(Banner $banner, BannerDataService $bannerDataService): void
    {
        if ($bannerDataService->getImageUrl() === null && $banner->image) {
            $bannerDataService->setImageUrl($banner->image);
        }
    }

    private function getDataFromBanner(Banner $banner): array
    {
        return [
            'title'       => $banner->title,
            'image_url'   => $banner->image,
            'content'     => $banner->content,
            'button_text' => $banner->button_text,
            'button_url'  => $banner->button_url,
            'product_id'  => $banner->product_id,
            'category_id' => $banner->category_id,
            'type'        => $banner->type,
            'active'      => $banner->active,
            'sort'        => $banner->sort,
        ];
    }

    private function initFromBannerDataService(BannerDataService $bannerDataService): void
    {
        $this->setBannerDataService($bannerDataService);
    }

    private function setBannerDataService(BannerDataService $bannerDataService): void
    {
        $this->bannerDataService = $bannerDataService;
    }

    private function getBanner(): ?Banner
    {
        return $this->banner;
    }

    private function setBanner(Banner $banner): void
    {
        $this->banner = $banner;
    }

    private function getBannerDataService(): BannerDataService
    {
        return $this->bannerDataService;
    }

    private function getDataCacheKey(array $data, string $type): string
    {
        $strData = md5(json_encode($data));
        $key = self::REDIS_KEY . ":{$type}:{$strData}";
        $this->registerDataCacheKey($key);
        return $key;
    }

    protected function getKeysCacheKey(): string
    {
        return self::REDIS_KEY . ":keys";
    }

    private function getIndexCacheKey(array $data): string
    {
        return $this->getDataCacheKey($data, 'index');
    }

    private function getProductCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":product:{$id}";
    }

    private function getCategoryCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":category:{$id}";
    }

    protected function refreshIndex(): void
    {
        $this->unregisterDataCacheKey();
    }

    protected function refreshShow(Banner $banner): void
    {
        $this->refreshShowById($banner->id);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getProductCacheKey($id));
        Cache::forget($this->getCategoryCacheKey($id));
    }

    protected function getIndexRelations(): array
    {
        return [
            ['service' => new ProductService()],
            ['service' => new CategoryService()],
        ];
    }

    protected function getShowRelations(Model $model): array
    {
        return [
            ['service' => new ProductService(),  'model'  => $model->product],
            ['service' => new CategoryService(), 'model'  => $model->category],
        ];
    }

    private function getBannerFormData(): array
    {
        $bannerDataService = $this->getBannerDataService();
        return [
            'title'       => $bannerDataService->getTitle(),
            'image'       => $bannerDataService->getImageUrl(),
            'content'     => $bannerDataService->getContent(),
            'button_text' => $bannerDataService->getButtonText(),
            'button_url'  => $bannerDataService->getButtonUrl(),
            'product_id'  => $bannerDataService->getProductId(),
            'category_id' => $bannerDataService->getCategoryId(),
            'type'        => $bannerDataService->getType() ?? $this->getDefaultType(),
            'active'      => $bannerDataService->getActive() ?? false,
            'sort'        => $bannerDataService->getSort() ?? 0,
        ];
    }

    private function getDefaultType(): string
    {
        return Banner::getDefaultType();
    }

    public function storeBanner(): Banner|false
    {
        try {
            DB::beginTransaction();
            $this->prepareImage();
            $banner = Banner::query()->create($this->getBannerFormData());
            if (empty($banner)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setBanner($banner);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($banner->id);
        $relationsAfter = $this->getRelations($banner);
        $this->refreshRelations($relationsAfter);
        return $banner;
    }

    private function prepareImage(): void
    {
        $bannerDataService = $this->getBannerDataService();
        $image = $bannerDataService->getImage();
        if (empty($image)) {
            if ($bannerDataService->getImageClear()) {
                $bannerDataService->clearImageUrl();
            }
            return;
        }
        $imageUrl = $this->putImageToStorage($image);
        $bannerDataService->setImageUrl($imageUrl);
    }

    public function updateBanner(): bool
    {
        $banner = $this->getBanner();
        $relationsBefore = $this->getRelations($banner);
        try {
            DB::beginTransaction();
            $this->prepareImage();
            $this->syncBanner();
            if ($banner->update($this->getBannerFormData()) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($banner->id);
        $this->refreshRelations($relationsBefore);
        $banner = $banner->fresh();
        $relationsAfter = $this->getRelations($banner);
        $this->refreshRelations($relationsAfter);
        return true;
    }

    private function syncBanner(): void
    {
        $this->syncBannerImage();
    }

    private function syncBannerImage(): void
    {
        $banner = $this->getBanner();
        $bannerDataService = $this->getBannerDataService();
        if ($banner->image && $bannerDataService->getImageUrl() !== $banner->image) {
            $this->deleteImageFromStorage($banner->image);
        }
    }

    public function deleteBanner(): bool
    {
        $banner = $this->getBanner();
        $relationsBefore = $this->getRelations($banner);
        $idBefore = $banner->id;
        try {
            DB::beginTransaction();
            if ($banner->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            $this->deleteBannerImage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($idBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    private function deleteBannerImage(): void
    {
        $banner = $this->getBanner();
        if ($banner->image) {
            $this->deleteImageFromStorage($banner->image);
        }
    }

    public function getBanners(array $data): Collection
    {
        return Cache::remember($this->getIndexCacheKey($data), $this->getDefaultTtl(), function () use ($data) {
            return $this->loadBanners($data);
        });
    }

    protected function loadBanners(array $data): Collection
    {
        $types = $data['types'] ?? [];
        list($sort, $order) = $this->getDefaultSort();
        return Banner::query()->orderBy($sort, $order)->where([
            $this->getIsActiveCondition(),
        ])->whereIn('type', $types)->get();
    }

    public function getProduct(Banner $banner): ?Product
    {
        return Cache::remember(
            $this->getProductCacheKey($banner->id),
            $this->getDefaultTtl(),
            function () use ($banner) {
                return $banner->product;
            }
        );
    }

    public function getCategory(Banner $banner): ?Category
    {
        return Cache::remember(
            $this->getCategoryCacheKey($banner->id),
            $this->getDefaultTtl(),
            function () use ($banner) {
                return $banner->category;
            }
        );
    }
}
