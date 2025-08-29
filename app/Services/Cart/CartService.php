<?php

namespace App\Services\Cart;

use App\Http\Resources\Product\ProductResource;
use App\Models\Product;

class CartService
{
    private array $cart = [];

    public function __construct(array $data)
    {
        if (empty($data)) {
            return;
        }
        $this->init($data);
    }

    public function init(array $data): void
    {
        $cart = [];
        $productIds = $this->getProductIds($data);
        $products = Product::whereIn('id', $productIds)->get();
        foreach ($this->prepareCartItems($data) as $productId => $quantity) {
            $product = $products->where('id', $productId)->first();
            $cart[] = [
                'product'  => new ProductResource($product),
                'quantity' => min($quantity, $product->count),
            ];
        }
        $this->cart = $cart;
    }

    public function getProductIds(array $data): array
    {
        return array_column($data, 'id');
    }

    private function prepareCartItems(array $data): array
    {
        $cartItems = [];
        foreach ($data as $item) {
            if (empty($item['id']) || empty($item['qty'])) {
                continue;
            }
            $productId = (int)$item['id'];
            $quantity = (int)$item['qty'];
            $cartItems[$productId] = $quantity;
        }
        return $cartItems;
    }

    public function getCart(): array
    {
        return $this->cart;
    }
}
