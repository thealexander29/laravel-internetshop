<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

trait SiteTrait
{
    const SITE_CONFIG_NAME = 'site';

    private array $siteConfig = [];

    private function initSiteConfig(): void
    {
        $this->siteConfig = Config::get(self::SITE_CONFIG_NAME) ?? [];
    }

    private function getSiteConfig(): array
    {
        if (empty($this->siteConfig)) {
            $this->initSiteConfig();
        }
        return $this->siteConfig;
    }

    public function getImagePath(): string
    {
        return $this->getSiteConfig()['image_path'] ?? '';
    }

    public function getDefaultImage(): string
    {
        return $this->getSiteConfig()['default_image'] ?? '';
    }

    private function putImageToStorage(UploadedFile $image): string
    {
        return Storage::disk('public')->put($this->getImagePath(), $image);
    }

    private function deleteImageFromStorage(string $imagePath): void
    {
        Storage::disk('public')->delete($imagePath);
    }

    public function getCurrency(): string
    {
        return $this->getSiteConfig()['currency'] ?? '';
    }

    public function getPrintPriceTemplate(): string
    {
        return $this->getSiteConfig()['print_price_template'] ?? '';
    }

    public function getPrintPrice(float $price): string
    {
        return str_replace(['{price}', '{currency}'], [
            $price,
            $this->getCurrency(),
        ], $this->getPrintPriceTemplate());
    }
}
