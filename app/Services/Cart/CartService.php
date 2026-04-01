<?php

namespace App\Services\Cart;

use App\Http\Resources\Order\OrderProductResource;
use App\Http\Resources\Product\ShowProductResource;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Services\Order\OrderService;
use App\Services\Product\ProductService;

class CartService implements CartServiceInterface
{
    private array $cart = [];
    private bool $hasOrder;
    private OrderService $orderService;
    private ProductService $productService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
        $this->productService = new ProductService();
        $this->hasOrder = $orderService->getOrder() !== null;
        $this->init($orderService->getOrderDataService()->getCart());
    }

    public function getOrderService(): OrderService
    {
        return $this->orderService;
    }

    public function getProductService(): ProductService
    {
        return $this->productService;
    }

    private function init(array $data): void
    {
        $this->hasOrder ? $this->initOrderCart($data) : $this->initStoreCart($data);
    }

    private function initOrderCart(array $data): void
    {
        $cart = [];
        foreach ($this->prepareCart($data) as $productId => $quantity) {
            $orderProduct = $this->getOrderProduct($productId);
            $quantity = $orderProduct->quantity;
            $cart[] = $this->prepareCartItem($orderProduct, $quantity);
        }
        $this->cart = $cart;
    }

    private function initStoreCart(array $data): void
    {
        $cart = [];
        foreach ($this->prepareCart($data) as $productId => $quantity) {
            $product = $this->getProduct($productId);
            if (empty($product)) {
                continue;
            }
            $quantity = min($quantity, $product->count);
            if ($quantity <= 0) {
                continue;
            }
            $cart[] = $this->prepareCartItem($product, $quantity);
        }
        $this->cart = $cart;
    }

    private function prepareCart(array $data): array
    {
        $cartItems = [];
        foreach ($data as $item) {
            if (is_array($item) === false || empty($item['id']) || empty($item['qty'])) {
                continue;
            }
            $productId = (int)$item['id'];
            $quantity = (int)$item['qty'];
            $cartItems[$productId] = $quantity;
        }
        return $cartItems;
    }

    private function getProduct(int $id): ?Product
    {
        return $this->getProductService()->getProductById($id);
    }

    private function getOrderProduct(int $productId): ?OrderProduct
    {
        if ($this->hasOrder === false) {
            return null;
        }
        return OrderProduct::query()->where([
            'product_id' => $productId,
            'order_id'   => $this->getOrderService()->getOrder()->id,
        ])->first();
    }

    private function prepareCartItem(Product|OrderProduct $model, int $quantity): array
    {
        $orderService = $this->getOrderService();
        $total = $model->price * $quantity;
        $subTotal = $model->sub_total ?? $this->calculateSubTotal($model, $quantity);
        $discount = $model->discount ?? $subTotal - $total;
        $cartItem = $model->order_id !== null
            ? ['order_product' => new OrderProductResource($model)]
            : ['product' => new ShowProductResource($model)];
        return array_merge($cartItem, [
            'quantity'        => $quantity,
            'sub_total'       => $subTotal,
            'discount'        => $discount,
            'total'           => $total,
            'print_sub_total' => $orderService->getPrintPrice($subTotal),
            'print_discount'  => "-{$orderService->getPrintPrice($discount)}",
            'print_total'     => $orderService->getPrintPrice($total),
        ]);
    }

    private function calculateSubTotal(Product|OrderProduct $model, int $quantity): float
    {
        return max($model->old_price, $model->price) * $quantity;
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
