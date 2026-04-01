<?php

namespace Tests\Feature\API\Cart;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/cart';
    protected const PRODUCT_SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'product:show_by_id:{id}';
    protected const SHIPPING_INDEX_CACHE_KEY = 'shipping:index';
    protected const SHIPPING_SHOW_CACHE_KEY_TEMPLATE = 'shipping:show:{id}';
    protected const PAYMENT_INDEX_CACHE_KEY = 'payment:index';
    protected const PAYMENT_SHOW_CACHE_KEY_TEMPLATE = 'payment:show:{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getProductShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getShippingIndexCacheKey(): string
    {
        return self::SHIPPING_INDEX_CACHE_KEY;
    }

    protected function getShippingShowCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHIPPING_SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function getPaymentIndexCacheKey(): string
    {
        return self::PAYMENT_INDEX_CACHE_KEY;
    }

    protected function getPaymentShowCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PAYMENT_SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonCart(array $data): array
    {
        $baseService = new BaseService();
        $cart = $this->makeCart($data['cart']);
        $shippingId = $data['shipping_id'] ?? null;
        $paymentId = $data['payment_id'] ?? null;
        $availableShippings = Shipping::query()
            ->whereIn('code', ['pickup', 'courier', 'click'])
            ->orderBy('id')
            ->get();
        $validShippings = $availableShippings->reject(function (Shipping $shipping) use ($cart) {
            return empty($cart);
        });
        $shipping = $shippingId ? $validShippings->find($shippingId) : null;
        $availablePayments = Payment::query()
            ->whereIn('code', ['cod', 'balance'])
            ->orderBy('id')
            ->get();
        $validPayments = $availablePayments->reject(function (Payment $payment) use ($shipping) {
            return empty($shipping) || $payment->code === 'cod' && $shipping->code === 'click';
        });
        $payment = $paymentId ? $validPayments->find($paymentId) : null;
        $subTotal = $this->getSubTotal($cart);
        $discount = $this->getDiscount($cart);
        $cartTotal = $this->getCartTotal($cart);
        $delivery = $shipping ? $this->getDelivery($shipping, $cartTotal) : 0;
        $total = $cartTotal + $delivery;
        return [
            'cart'         => $cart,
            'shippings'    => $this->makeJsonShippings($validShippings),
            'shipping'     => $shipping?->id,
            'payments'     => $this->makeJsonPayments($validPayments),
            'payment'      => $payment?->id,
            'need_address' => $shipping && $this->isNeedAddress($shipping),
            'totals'       => [
                'sub_total' => $subTotal,
                'discount'  => $discount,
                'delivery'  => $delivery,
                'total'     => $total,
            ],
            'print_totals' => [
                'sub_total' => $baseService->getPrintPrice($subTotal),
                'discount'  => $baseService->getPrintPrice($discount),
                'delivery'  => $baseService->getPrintPrice($delivery),
                'total'     => $baseService->getPrintPrice($total),
            ],
        ];
    }

    protected function makeCart(array $cartData): array
    {
        $cart = [];
        $baseService = new BaseService();
        foreach ($cartData as $cartItem) {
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
            $cart[] = [
                'product'         => $this->makeJsonShowProduct($product),
                'quantity'        => $quantity,
                'sub_total'       => $subTotal,
                'discount'        => $discount,
                'total'           => $total,
                'print_sub_total' => $baseService->getPrintPrice($subTotal),
                'print_discount'  => "-{$baseService->getPrintPrice($discount)}",
                'print_total'     => $baseService->getPrintPrice($total),
            ];
        }
        return $cart;
    }

    protected function makeJsonShippings(Collection $shippings): array
    {
        return $shippings->map(fn (Shipping $shipping) => $this->makeJsonShipping($shipping))->toArray();
    }

    protected function makeJsonShipping(?Shipping $shipping): ?array
    {
        return $shipping ? [
            'id'    => $shipping->id,
            'code'  => $shipping->code,
            'title' => $shipping->title,
        ] : null;
    }

    protected function makeJsonPayments(Collection $payments): array
    {
        return $payments->map(fn (Payment $payment) => $this->makeJsonPayment($payment))->toArray();
    }

    protected function makeJsonPayment(?Payment $payment): ?array
    {
        return $payment ? [
            'id'    => $payment->id,
            'code'  => $payment->code,
            'title' => $payment->title,
        ] : null;
    }

    protected function isNeedAddress(Shipping $shipping): bool
    {
        return in_array($shipping->code, ['courier', 'click'], true);
    }

    protected function getSubTotal(array $cart): float
    {
        $subTotal = 0;
        foreach ($cart as $item) {
            $subTotal += $item['sub_total'];
        }
        return $subTotal;
    }

    protected function getDiscount(array $cart): float
    {
        $discount = 0;
        foreach ($cart as $item) {
            $discount += $item['discount'];
        }
        return $discount;
    }

    protected function getCartTotal(array $cart): float
    {
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['total'];
        }
        return $cartTotal;
    }

    protected function getDelivery(Shipping $shipping, float $cartTotal): float
    {
        return match ($shipping->code) {
            'courier' => $cartTotal < 5000 ? 100 : 0,
            'click'   => max(100, $cartTotal * 5 / 100),
            default   => 0,
        };
    }

    protected function makeJsonEmptyCart(): array
    {
        $baseService = new BaseService();
        return [
            'cart'         => [],
            'shippings'    => [],
            'shipping'     => null,
            'payments'     => [],
            'payment'      => null,
            'need_address' => false,
            'totals'       => [
                'sub_total' => 0,
                'discount'  => 0,
                'delivery'  => 0,
                'total'     => 0,
            ],
            'print_totals' => [
                'sub_total' => $baseService->getPrintPrice(0),
                'discount'  => $baseService->getPrintPrice(0),
                'delivery'  => $baseService->getPrintPrice(0),
                'total'     => $baseService->getPrintPrice(0),
            ],
        ];
    }
}
