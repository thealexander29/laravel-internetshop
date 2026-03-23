<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Models\Group;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getPrintSaleTemplate(): string;

    public function getSale(): int;

    public function getPrintSale(): ?string;

    public function storeProduct(): Product|false;

    public function updateProduct(): bool;

    public function deleteProduct(): bool;

    public function getProducts(array $data): LengthAwarePaginator;

    public function getFilterData(array $data): array;

    public function getSortData(): array;

    public function getProductTabs(array $data): array;

    public function getShowUrlTemplate(): string;

    public function getShowUrl(?string $sku = null): ?string;

    public function getProductById(int $id): ?Product;

    public function getProductBySku(string $sku): Product;

    public function getCategory(Product $product): ?Category;

    public function getTags(Product $product): Collection;

    public function getColors(Product $product): Collection;

    public function getGroup(Product $product): ?Group;

    public function getProductImages(Product $product): Collection;

    public function getActiveProductReviews(Product $product): Collection;

    public function getBanners(Product $product): Collection;
}
