<?php

namespace App\Services\Cart;

use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Services\Order\OrderService;

class CartService implements CartServiceInterface
{
    private array $cart = [];
    private OrderService $orderService;

    public function __construct(OrderService $orderService, array $data)
    {
        $this->orderService = $orderService;
        $this->init($data);
    }

    public function getOrderService(): OrderService
    {
        return $this->orderService;
    }

    private function init(array $data): void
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

    private function getProductIds(array $data): array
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

    public function getCartTotal(): float
    {
        $total = 0;
        foreach ($this->cart as $cartItem) {
            $total += $cartItem['product']['price'] * $cartItem['quantity'];
        }
        return $total;
    }

    public function isValid(): bool
    {
        return empty($this->cart) === false;
    }
}
