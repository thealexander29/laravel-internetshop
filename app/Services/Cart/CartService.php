<?php

namespace App\Services\Cart;

use App\Http\Resources\Product\ProductResource;
use App\Models\Product;

class CartService
{
    private array $items;

    public function __construct(array $data)
    {
        if (empty($data['items'])) {
            return;
        }
        $this->init($data['items']);
    }

    public function init(array $items): void
    {
        $cartItems = [];
        $productIds = $this->getProductIds($items);
        $products = Product::whereIn('id', $productIds)->get();
        foreach ($this->prepareCartItems($items) as $productId => $quantity) {
            $product = $products->where('id', $productId)->first();
            $cartItems[] = [
                'product'  => new ProductResource($product),
                'quantity' => min($quantity, $product->count),
            ];
        }
        $this->items = $cartItems;
    }

    public function getProductIds(array $items): array
    {
        return array_column($items, 'id');
    }

    private function prepareCartItems(array $items): array
    {
        $cartItems = [];
        foreach ($items as $item) {
            if (empty($item['id']) || empty($item['qty'])) {
                continue;
            }
            $productId = (int)$item['id'];
            $quantity = (int)$item['qty'];
            $cartItems[$productId] = $quantity;
        }
        return $cartItems;
    }

    public function getItems(): array
    {
        return $this->items;
    }
}
