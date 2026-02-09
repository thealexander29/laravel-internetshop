<?php

namespace App\Services\Wishlist;

use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Services\Product\ProductService;

class WishlistService implements WishlistServiceInterface
{
    private array $wishlist = [];
    private ProductService $productService;

    public function __construct(array $data)
    {
        $this->productService = new ProductService();
        $this->init($data);
    }

    public function getProductService(): ProductService
    {
        return $this->productService;
    }

    private function init(array $data): void
    {
        $wishlist = [];
        foreach ($this->prepareWishlist($data) as $productId => $value) {
            $product = $this->getProduct($productId);
            if (empty($product)) {
                continue;
            }
            $wishlist[] = $this->prepareWishlistItem($product);
        }
        $this->wishlist = $wishlist;
    }

    private function prepareWishlist(array $data): array
    {
        $wishlistItems = [];
        foreach ($data as $item) {
            if (empty($item['id'])) {
                continue;
            }
            $productId = (int)$item['id'];
            $wishlistItems[$productId] = true;
        }
        return $wishlistItems;
    }

    private function getProduct(int $productId): ?Product
    {
        return Product::query()->where([
            $this->getProductService()->getIsActiveCondition(),
        ])->find($productId);
    }

    private function prepareWishlistItem(Product $product): array
    {
        return ['product' => new ProductResource($product)];
    }

    public function getWishlist(): array
    {
        return $this->wishlist;
    }

    public function isValid(): bool
    {
        return empty($this->wishlist) === false;
    }
}
