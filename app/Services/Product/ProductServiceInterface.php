<?php

namespace App\Services\Product;

use App\Models\Product;

interface ProductServiceInterface
{
    public function getProductDataService(): ProductDataService;

    public function getProduct(): ?Product;

    public function setProduct(Product $product): void;

    public function getCurrency(): string;

    public function getPrintPriceTemplate(): string;

    public function getPrintSaleTemplate(): string;

    public function getPrintPrice(): string;

    public function getPrintOldPrice(): string;

    public function getSale(): int;

    public function getPrintSale(): ?string;
}
