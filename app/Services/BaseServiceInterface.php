<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

interface BaseServiceInterface
{

    public function getSiteUrl(): string;

    public function getAdminUrl(): string;

    public function getStoragePath(): string;

    public function getImagePath(): string;

    public function getDefaultImage(): string;

    public function getImageUrl(?string $image = null): string;

    public function getDefaultBackgroundImage(): string;

    public function getBackgroundImageUrl(?string $image = null): string;

    public function getStorageDisk(): string;

    public function getImageFromStorage(UploadedFile $image): string;

    public function getCurrency(): string;

    public function getPrintPriceTemplate(): string;

    public function getPersonalUrl(): string;

    public function getUnsubscribeUrlTemplate(): string;

    public function getVerifyApiUrl(): string;

    public function getVerifySiteUrl(): string;

    public function prepareSiteVerifyUrl(string $url): string;

    public function getResetPasswordApiUrl(): string;

    public function getResetPasswordSiteUrl(): string;

    public function prepareSiteResetPasswordUrl(string $url): string;

    public function getPrintPrice(float $price): string;

    public function getIsActiveCondition(): array;

    public function getDefaultPage(): int;

    public function getDefaultPageSize(): int;

    public function getDefaultSort(): array;

    public function getDefaultTtl(): int;

    public function getParentCacheKey(int $id): string;

    public function getChildrenCacheKey(int $id): string;

    public function getAuthTokenType(): string;

    public function getAuthTokenLength(): string;
}
