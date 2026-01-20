<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

class BaseService
{
    const BASE_CONFIG_NAME = 'base';
    const DEFAULT_PAGE = 1;
    const DEFAULT_PAGE_SIZE = 10;
    const DEFAULT_SORT = 'id-asc';

    protected array $baseConfig = [];

    protected function initBaseConfig(): void
    {
        $this->baseConfig = Config::get(self::BASE_CONFIG_NAME) ?? [];
    }

    protected function getBaseConfig(): array
    {
        if (empty($this->baseConfig)) {
            $this->initBaseConfig();
        }
        return $this->baseConfig;
    }

    public function getStoragePath(): string
    {
        return $this->getBaseConfig()['storage_path'] ?? '';
    }

    public function getImagePath(): string
    {
        return $this->getBaseConfig()['image_path'] ?? '';
    }

    public function getDefaultImage(): string
    {
        return $this->getBaseConfig()['default_image'] ?? '';
    }

    public function getImageUrl(?string $image = null): string
    {
        $imagePath = $image ? "{$this->getStoragePath()}{$image}" : $this->getDefaultImage();
        return url($imagePath);
    }

    public function getDefaultBackgroundImage(): string
    {
        return $this->getBaseConfig()['default_background_image'] ?? '';
    }

    public function getBackgroundImageUrl(?string $image = null): string
    {
        $imagePath = $image ? "{$this->getStoragePath()}{$image}" : $this->getDefaultBackgroundImage();
        return url($imagePath);
    }

    protected function putImageToStorage(UploadedFile $image): string
    {
        return Storage::disk('public')->put($this->getImagePath(), $image);
    }

    protected function deleteImageFromStorage(string $imagePath): void
    {
        Storage::disk('public')->delete($imagePath);
    }

    public function getCurrency(): string
    {
        return $this->getBaseConfig()['currency'] ?? '';
    }

    public function getPrintPriceTemplate(): string
    {
        return $this->getBaseConfig()['print_price_template'] ?? '';
    }

    public function getPrintPrice(float $price): string
    {
        return str_replace(['{price}', '{currency}'], [
            $price,
            $this->getCurrency(),
        ], $this->getPrintPriceTemplate());
    }

    public static function getIsActiveCondition(): array
    {
        return ['active', 1];
    }

    public function getDefaultPage(): int
    {
        return $this->getBaseConfig()['default_page'] ?? self::DEFAULT_PAGE;
    }

    public function getDefaultPageSize(): int
    {
        return $this->getBaseConfig()['default_page_size'] ?? self::DEFAULT_PAGE_SIZE;
    }

    public function getDefaultSort(): array
    {
        $defaultSort = $this->getBaseConfig()['default_sort'] ?? self::DEFAULT_SORT;
        return explode('-', $defaultSort);
    }
}
