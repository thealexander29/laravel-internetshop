<?php

namespace App\Services;

interface BaseServiceInterface
{
    public function getStoragePath(): string;

    public function getImagePath(): string;

    public function getDefaultImage(): string;

    public function getImageUrl(?string $image = null): string;

    public function getDefaultBackgroundImage(): string;

    public function getBackgroundImageUrl(?string $image = null): string;

    public function getCurrency(): string;

    public function getPrintPriceTemplate(): string;

    public function getPersonalUrl(): string;

    public function getUnsubscribeUrlTemplate(): string;

    public function getPrintPrice(float $price): string;

    public function getIsActiveCondition(): array;

    public function getDefaultPage(): int;

    public function getDefaultPageSize(): int;

    public function getDefaultSort(): array;

    public function getDefaultTtl(): int;

    public function getParentCacheKey(int $id): string;

    public function getChildrenCacheKey(int $id): string;
}
