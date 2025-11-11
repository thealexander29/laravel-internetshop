<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getProduct(): ?Product;

    public function setProduct(Product $product): void;

    public function getProductDataService(): ProductDataService;

    public function getPageSize(): int;

    public function getDefaultMinPrice(): int;

    public function getDefaultMaxPrice(): int;

    public function getSale(): int;

    public function getPrintSale(): ?string;

    public function storeProduct(): Product|false;

    public function updateProduct(): Product;

    public function getProducts(array $data): LengthAwarePaginator;

    public function getFilterData(): array;

    public function getSortData(): array;

    public function getDefaultSort(): string;
}
