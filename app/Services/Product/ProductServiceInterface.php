<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getCategoryCacheKey(string $sku): string;

    public function getTagsCacheKey(string $sku): string;

    public function getColorsCacheKey(string $sku): string;

    public function getGroupCacheKey(string $sku): string;

    public function getImagesCacheKey(string $sku): string;

    public function getReviewsCacheKey(string $sku): string;

    public function getBannersCacheKey(string $sku): string;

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

    public function getProductBySku(string $sku): Product;
}
