<?php

namespace App\Services\Banner;

use App\Models\Banner;
use App\Services\BaseService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class BannerService extends BaseService implements BannerServiceInterface
{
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
            'type'        => $bannerDataService->getType(),
            'active'      => $bannerDataService->getActive() ?? false,
            'sort'        => $bannerDataService->getSort() ?? 0,
        ];
    }

    public function storeBanner(): Banner|false
    {
        try {
            DB::beginTransaction();
            $this->prepareImage();
            $banner = Banner::query()->create($this->getBannerFormData());
            if ($banner) {
                $this->setBanner($banner);
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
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

    public function updateBanner(): Banner
    {
        $banner = $this->getBanner();
        try {
            DB::beginTransaction();
            $this->prepareImage();
            $this->syncBanner();
            $banner->update($this->getBannerFormData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $banner;
        }
        return $banner;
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
        try {
            DB::beginTransaction();
            $banner->delete();
            $this->deleteBannerImage();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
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
        $types = $data['types'] ?? [];
        list($sort, $order) = $this->getDefaultSort();
        return Banner::query()->orderBy($sort, $order)->where([
            self::getIsActiveCondition(),
        ])->whereIn('type', $types)->get();
    }
}
