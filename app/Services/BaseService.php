<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

class BaseService implements BaseServiceInterface
{
    const REDIS_KEY = 'base';
    const BASE_CONFIG_NAME = 'base';
    const DEFAULT_STORAGE_DISK = 'public';
    const DEFAULT_PAGE = 1;
    const DEFAULT_PAGE_SIZE = 10;
    const DEFAULT_SORT = 'id-asc';
    const DEFAULT_TTL = 60 * 60 * 24;
    const DEFAULT_ACTIVE_FIELD = 'active';
    const DEFAULT_ACTIVE_VALUE = 1;

    private array $config = [];

    private function initConfig(): void
    {
        $this->config = Config::get(self::BASE_CONFIG_NAME) ?? [];
    }

    private function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
    }

    public function getSiteUrl(): string
    {
        return config('app.url');
    }

    public function getAdminUrl(): string
    {
        return config('app.url');
    }

    public function getStoragePath(): string
    {
        return $this->getConfig()['storage_path'] ?? '';
    }

    public function getImagePath(): string
    {
        return $this->getConfig()['image_path'] ?? '';
    }

    public function getDefaultImage(): string
    {
        return $this->getConfig()['default_image'] ?? '';
    }

    public function getImageUrl(?string $image = null): string
    {
        $imagePath = $image ? "{$this->getStoragePath()}{$image}" : $this->getDefaultImage();
        return url($imagePath);
    }

    public function getDefaultBackgroundImage(): string
    {
        return $this->getConfig()['default_background_image'] ?? '';
    }

    public function getBackgroundImageUrl(?string $image = null): string
    {
        $imagePath = $image ? "{$this->getStoragePath()}{$image}" : $this->getDefaultBackgroundImage();
        return url($imagePath);
    }

    public function getStorageDisk(): string
    {
        return $this->getConfig()['storage_disk'] ?? self::DEFAULT_STORAGE_DISK;
    }

    public function getImageFromStorage(UploadedFile $image): string
    {
        return "{$this->getImagePath()}/{$image->hashName()}";
    }

    protected function putImageToStorage(UploadedFile $image): string
    {
        return Storage::disk($this->getStorageDisk())->put("/{$this->getImagePath()}", $image);
    }

    protected function deleteImageFromStorage(string $imagePath): void
    {
        Storage::disk($this->getStorageDisk())->delete($imagePath);
    }

    public function getCurrency(): string
    {
        return $this->getConfig()['currency'] ?? '';
    }

    public function getPrintPriceTemplate(): string
    {
        return $this->getConfig()['print_price_template'] ?? '';
    }

    public function getPersonalUrl(): string
    {
        return $this->getSiteUrl() . $this->getConfig()['personal_url'] ?? '';
    }

    public function getUnsubscribeUrlTemplate(): string
    {
        return $this->getSiteUrl() . $this->getConfig()['unsubscribe_url_template'] ?? '';
    }

    public function getVerifyApiUrl(): string
    {
        return $this->getAdminUrl() . $this->getConfig()['verify_api_path'] ?? '';
    }

    public function getVerifySiteUrl(): string
    {
        return $this->getSiteUrl() . $this->getConfig()['verify_site_path'] ?? '';
    }

    public function prepareSiteVerifyUrl(string $url): string
    {
        return str_replace($this->getVerifyApiUrl(), $this->getVerifySiteUrl(), $url);
    }

    public function getResetPasswordApiUrl(): string
    {
        return $this->getAdminUrl() . $this->getConfig()['reset_password_api_path'] ?? '';
    }

    public function getResetPasswordSiteUrl(): string
    {
        return $this->getSiteUrl() . $this->getConfig()['reset_password_site_path'] ?? '';
    }

    public function prepareSiteResetPasswordUrl(string $url): string
    {
        return str_replace($this->getResetPasswordApiUrl(), $this->getResetPasswordSiteUrl(), $url);
    }

    public function getPrintPrice(float $price): string
    {
        return str_replace(['{price}', '{currency}'], [
            $price,
            $this->getCurrency(),
        ], $this->getPrintPriceTemplate());
    }

    public function getIsActiveCondition(): array
    {
        $activeField = $this->getConfig()['active_field'] ?? self::DEFAULT_ACTIVE_FIELD;
        $activeValue = $this->getConfig()['active_value'] ?? self::DEFAULT_ACTIVE_VALUE;
        return [$activeField, $activeValue];
    }

    public function getDefaultPage(): int
    {
        return $this->getConfig()['default_page'] ?? self::DEFAULT_PAGE;
    }

    public function getDefaultPageSize(): int
    {
        return $this->getConfig()['default_page_size'] ?? self::DEFAULT_PAGE_SIZE;
    }

    public function getDefaultSort(): array
    {
        $defaultSort = $this->getConfig()['default_sort'] ?? self::DEFAULT_SORT;
        return explode('-', $defaultSort);
    }

    public function getDefaultTtl(): int
    {
        return $this->getConfig()['default_ttl'] ?? self::DEFAULT_TTL;
    }

    public function getParentCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":parent:{$id}";
    }

    public function getChildrenCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":children:{$id}";
    }

    protected function getRelations(Model $model): array
    {
        return [
            'index' => $this->getIndexRelations(),
            'show'  => $this->getShowRelations($model),
        ];
    }

    protected function getIndexRelations(): array
    {
        return [];
    }

    protected function getShowRelations(Model $model): array
    {
        return [];
    }

    protected function refreshRelations(array $relations): void
    {
        $this->refreshIndexRelations($relations['index'] ?? []);
        $this->refreshShowRelations($relations['show'] ?? []);
    }

    protected function refreshIndexRelations(array $relations): void
    {
        foreach ($relations as $relation) {
            $service = $relation['service'] ?? null;
            if ($service && method_exists($service, 'refreshIndex')) {
                $service->refreshIndex();
            }
        }
    }

    protected function refreshShowRelations(array $relations): void
    {
        foreach ($relations as $relation) {
            if (empty($relation['models']) === false) {
                $this->refreshModels($relation);
            }
            if (empty($relation['model']) === false) {
                $this->refreshModel($relation, $relation['model']);
            }
        }
    }

    protected function refreshModels(array $relation): void
    {
        foreach ($relation['models'] as $model) {
            if (empty($model)) {
                continue;
            }
            $this->refreshModel($relation, $model);
        }
    }

    protected function refreshModel(array $relation, Model $model): void
    {
        $service = $relation['service'] ?? null;
        if ($service && method_exists($service, 'refreshShow')) {
            $service->refreshShow($model);
        }
    }

    protected function getKeysCacheKey(): string
    {
        return self::REDIS_KEY . ":keys";
    }

    protected function registerDataCacheKey(string $key): void
    {
        $keysCacheKey = $this->getKeysCacheKey();
        $keys = Cache::get($keysCacheKey, []);
        $keys[] = $key;
        Cache::put($keysCacheKey, $keys, $this->getDefaultTtl());
    }

    protected function unregisterDataCacheKey(): void
    {
        $keysCacheKey = $this->getKeysCacheKey();
        $keys = Cache::get($keysCacheKey, []);
        foreach ($keys as $key) {
            Cache::forget($key);
        }
        Cache::forget($keysCacheKey);
    }

    public function getAuthTokenType(): string
    {
        return $this->getConfig()['auth_token_type'] ?? '';
    }

    public function getAuthTokenLength(): string
    {
        return $this->getConfig()['auth_token_length'] ?? '';
    }
}
