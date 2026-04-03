<?php

namespace Tests\Feature\API\Order;

use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'orders';
    protected const INDEX_URI = '/api/orders';
    protected const STORE_URI = '/api/orders';
    protected const UPDATE_STATUS_CLICK_URI_TEMPLATE = '/api/orders/{id}/click';
    protected const UPDATE_STATUS_CANCEL_URI_TEMPLATE = '/api/orders/{id}/cancel';
    protected const UPDATE_PAYMENT_STATUS_PAY_URI_TEMPLATE = '/api/orders/{id}/pay';
    protected const PRODUCT_SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'product:show_by_id:{id}';
    protected const SHIPPING_SHOW_CACHE_KEY_TEMPLATE = 'shipping:show:{id}';
    protected const PAYMENT_SHOW_CACHE_KEY_TEMPLATE = 'payment:show:{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getStoreUri(): string
    {
        return self::STORE_URI;
    }

    protected function getUpdateStatusClickUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_STATUS_CLICK_URI_TEMPLATE);
    }

    protected function getUpdateStatusCancelUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_STATUS_CANCEL_URI_TEMPLATE);
    }

    protected function getUpdatePaymentStatusPayUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_PAYMENT_STATUS_PAY_URI_TEMPLATE);
    }

    protected function getProductShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getShippingShowCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHIPPING_SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function getPaymentShowCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PAYMENT_SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonOrders(Collection $orders): array
    {
        return $orders->map(
            fn (Order $order) => $this->makeJsonOrder($order)
        )->toArray();
    }

    protected function makeJsonOrder(?Order $order): ?array
    {
        return $order ? [
            'id'             => $order->id,
            'user_id'        => $order->user_id,
            'shipping_title' => $order->shippingTitle,
            'payment_title'  => $order->paymentTitle,
            'order_status'   => $order->statusTitle,
            'payment_status' => $order->paymentStatusTitle,
            'sub_total'      => $order->sub_total,
            'discount'       => $order->discount,
            'delivery'       => $order->delivery,
            'total'          => $order->total,
            'products'       => $this->makeJsonOrderProducts($order->products),
            'can_click'      => $order->canUserClick,
            'can_cancel'     => $order->canUserCancel,
            'can_pay'        => $order->canUserPay,
            'date_added'     => date('d.m.Y H:i', strtotime($order->created_at)),
        ] : null;
    }

    protected function makeJsonOrderProducts(Collection $orderProducts): array
    {
        return $orderProducts->map(
            fn (OrderProduct $orderProduct) => $this->makeJsonOrderProduct($orderProduct)
        )->toArray();
    }

    protected function makeJsonOrderProduct(?OrderProduct $orderProduct): ?array
    {
        return $orderProduct ? [
            'product'   => $this->makeJsonProduct($orderProduct->getProduct()),
            'title'     => $orderProduct->title,
            'sku'       => $orderProduct->sku,
            'image_url' => $orderProduct->imageUrl,
            'price'     => $orderProduct->price,
            'old_price' => $orderProduct->old_price,
            'quantity'  => $orderProduct->quantity,
            'sub_total' => $orderProduct->sub_total,
            'discount'  => $orderProduct->discount,
            'total'     => $orderProduct->total,
        ] : null;
    }

    protected function makeOrders(array $data, int $count = 1): Collection
    {
        $orderIds = [];
        for ($i = 0; $i < $count; ++$i) {
            $order = $this->makeOrder($data);
            $orderIds[] = $order->id;
        }
        return Order::query()->whereIn('id', $orderIds)->get();
    }

    protected function makeOrder(array $data): Order
    {
        $cart = $data['cart'];
        $user = $data['user'];
        $shipping = $data['shipping'];
        $payment = $data['payment'];
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => $data['status'] ?? 'created',
            'payment_status' => $data['payment_status'] ?? 'not_paid',
        ]);
        OrderContact::factory()->create(['order_id' => $order->id]);
        $orderProducts = $this->makeOrderProducts($order, $cart);
        $subTotal = 0;
        $discount = 0;
        $cartTotal = 0;
        foreach ($orderProducts as $orderProduct) {
            $subTotal += $orderProduct->sub_total;
            $discount += $orderProduct->discount;
            $cartTotal += $orderProduct->total;
        }
        $delivery = $this->getDelivery($shipping, $cartTotal);
        $total = $cartTotal + $delivery;
        $order->update([
            'sub_total' => $subTotal,
            'discount'  => $discount,
            'delivery'  => $discount,
            'total'     => $total,
        ]);
        return $order->fresh();
    }

    protected function makeOrderProducts(Order $order, array $cart): Collection
    {
        foreach ($cart as $cartItem) {
            if (empty($cartItem['id']) || empty($cartItem['qty'])) {
                continue;
            }
            $product = Product::find($cartItem['id']);
            if (empty($product)) {
                continue;
            }
            $quantity = min($cartItem['qty'], $product->count);
            $subTotal = max($product->old_price, $product->price) * $quantity;
            $total = $product->price * $quantity;
            $discount = $subTotal - $total;
            OrderProduct::factory()->create([
                'order_id'      => $order->id,
                'product_id'    => $product->id,
                'title'         => $product->title,
                'sku'           => $product->sku,
                'preview_image' => $product->preview_image,
                'price'         => $product->price,
                'old_price'     => $product->old_price,
                'quantity'      => $quantity,
                'sub_total'     => $subTotal,
                'discount'      => $discount,
                'total'         => $subTotal - $discount,
            ]);
        }
        return OrderProduct::query()->where('order_id', $order->id)->get();
    }
}
