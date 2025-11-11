<?php

namespace App\Services\Cart;

use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Services\Order\OrderService;
use App\Services\Product\ProductService;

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
            $productService = new ProductService($product);
            $quantity = min($quantity, $product->count);
            $total = $product->price * $quantity;
            $subTotal = max($product->old_price, $product->price) * $quantity;
            $discount = $subTotal - $total;
            $cart[] = [
                'product'         => new ProductResource($product),
                'quantity'        => $quantity,
                'sub_total'       => $subTotal,
                'discount'        => $discount,
                'total'           => $total,
                'print_sub_total' => $productService->getPrintPrice($subTotal),
                'print_discount'  => "-{$productService->getPrintPrice($discount)}",
                'print_total'     => $productService->getPrintPrice($total),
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

    public function getSubTotal(): float
    {
        $subTotal = 0;
        foreach ($this->cart as $cartItem) {
            $subTotal += $cartItem['sub_total'];
        }
        return $subTotal;
    }

    public function getDiscount(): float
    {
        $discount = 0;
        foreach ($this->cart as $cartItem) {
            $discount += $cartItem['discount'];
        }
        return $discount;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->cart as $cartItem) {
            $total += $cartItem['total'];
        }
        return $total;
    }

    public function isValid(): bool
    {
        return empty($this->cart) === false;
    }
}
