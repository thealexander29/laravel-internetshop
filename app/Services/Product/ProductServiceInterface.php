<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getCategoryCacheKey(int $id): string;

    public function getTagsCacheKey(int $id): string;

    public function getColorsCacheKey(int $id): string;

    public function getGroupCacheKey(int $id): string;

    public function getImagesCacheKey(int $id): string;

    public function getReviewsCacheKey(int $id): string;

    public function getBannersCacheKey(int $id): string;

    public function getPrintSaleTemplate(): string;

    public function getSale(): int;

    public function getPrintSale(): ?string;

    public function storeProduct(): Product|false;

    public function updateProduct(): Product;

    public function deleteProduct(): bool;

    public function getProducts(array $data): LengthAwarePaginator;

    public function getFilterData(array $data): array;

    public function getSortData(): array;

    public function getProductTabs(array $data): array;

    public function getShowUrlTemplate(): string;

    public function getShowUrl(?string $sku = null): ?string;

    public function getProductById(int $id): ?Product;

    public function getProductBySku(string $sku): Product;
}
