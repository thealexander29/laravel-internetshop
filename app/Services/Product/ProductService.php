<?php

namespace App\Services\Product;

use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use Illuminate\Support\Facades\Config;

class ProductService implements ProductServiceInterface
{
    const CONFIG_NAME = 'product';

    private array $config = [];
    private ?Product $product = null;
    private ProductDataService $productDataService;

    public function __construct(?Product $product = null, ?ProductDataService $productDataService = null)
    {
        $this->initConfig();
        if ($product) {
            $this->initFromProduct($product, $productDataService);
            return;
        }
        if ($productDataService === null) {
            $productDataService = new ProductDataService();
        }
        $this->initFromProductDataService($productDataService);
    }

    private function initConfig(): void
    {
        $this->config = Config::get(self::CONFIG_NAME) ?? [];
    }

    private function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
    }

    private function initFromProduct(Product $product, ?ProductDataService $productDataService = null): void
    {
        $this->initFromProductDataService(new ProductDataService([
            'data' => $productDataService?->getData() ?: new ProductResource($product),
        ]));
        $this->setProduct($product);
    }

    private function initFromProductDataService(ProductDataService $productDataService): void
    {
        $this->setProductDataService($productDataService);
    }

    public function getProductDataService(): ProductDataService
    {
        return $this->productDataService;
    }

    private function setProductDataService(ProductDataService $productDataService): void
    {
        $this->productDataService = $productDataService;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): void
    {
        $this->product = $product;
    }

    public function getCurrency(): string
    {
        return $this->getConfig()['currency'] ?? '';
    }

    public function getPrintPriceTemplate(): string
    {
        return $this->getConfig()['print_price_template'] ?? '';
    }

    public function getPrintSaleTemplate(): string
    {
        return $this->getConfig()['print_sale_template'] ?? '';
    }

    public function getPrintPrice(): string
    {
        return str_replace(['{price}', '{currency}'], [
            $this->getProduct()?->price ?? 0,
            $this->getCurrency(),
        ], $this->getPrintPriceTemplate());
    }

    public function getPrintOldPrice(): string
    {
        return str_replace(['{price}', '{currency}'], [
            $this->getProduct()?->old_price ?? 0,
            $this->getCurrency(),
        ], $this->getPrintPriceTemplate());
    }

    public function getSale(): int
    {
        $oldPrice = $this->getProduct()?->old_price;
        $price = $this->getProduct()?->price;
        if (empty($oldPrice) || $oldPrice <= $price) {
            return 0;
        }
        return ($oldPrice - $price) * 100 / $oldPrice;
    }

    public function getPrintSale(): ?string
    {
        $sale = $this->getSale();
        return $sale > 0 ? str_replace('{value}', $sale, $this->getPrintSaleTemplate()) : null;
    }
}
