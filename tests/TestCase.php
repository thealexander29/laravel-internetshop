<?php

namespace Tests;

use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected const INDEX_URI = '/';
    protected const ADMIN_INDEX_URI = '/admin';
    protected const ADMIN_LOGIN_URI = '/admin/login';
    protected const ADMIN_LOGOUT_URI = '/admin/logout';
    protected const ADMIN_PROFILE_URI_TEMPLATE = '/admin/users/{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getAdminIndexUri(): string
    {
        return self::ADMIN_INDEX_URI;
    }

    protected function getAdminLoginUri(): string
    {
        return self::ADMIN_LOGIN_URI;
    }

    protected function getAdminLogoutUri(): string
    {
        return self::ADMIN_LOGOUT_URI;
    }

    protected function getAdminProfileUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::ADMIN_PROFILE_URI_TEMPLATE);
    }

    protected function makeUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_user@test.ru',
        ], [
            'name'     => 'Test User',
            'email'    => 'test_user@test.ru',
            'password' => 'test_user',
            'role'     => User::ROLE_USER,
        ]);
    }

    protected function makeManagerUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_manager@test.ru',
        ], [
            'name'     => 'Test Manager',
            'email'    => 'test_manager@test.ru',
            'password' => 'test_manager',
            'role'     => User::ROLE_MANAGER,
        ]);
    }

    protected function makeAdminUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_admin@test.ru',
        ], [
            'name'     => 'Test Admin',
            'email'    => 'test_admin@test.ru',
            'password' => 'test_admin',
            'role'     => User::ROLE_ADMIN,
        ]);
    }

    protected function makeSuperAdminUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_superadmin@test.ru',
        ], [
            'name'     => 'Test Super Admin',
            'email'    => 'test_superadmin@test.ru',
            'password' => 'test_superadmin',
            'role'     => User::ROLE_SUPERADMIN,
        ]);
    }

    protected function actingAsUser(): TestCase
    {
        return $this->actingAs($this->makeUser());
    }

    protected function actingAsManager(): TestCase
    {
        return $this->actingAs($this->makeManagerUser());
    }

    protected function actingAsAdmin(): TestCase
    {
        return $this->actingAs($this->makeAdminUser());
    }

    protected function actingAsSuperAdmin(): TestCase
    {
        return $this->actingAs($this->makeSuperAdminUser());
    }

    protected function makePickupShipping(): Shipping
    {
        return Shipping::query()->firstOrcreate([
            'code' => 'pickup',
        ], [
            'title' => 'Test Pickup',
            'code'  => 'pickup',
        ]);
    }

    protected function makeCourierShipping(): Shipping
    {
        return Shipping::query()->firstOrcreate([
            'code' => 'courier',
        ], [
            'title' => 'Test Courier',
            'code'  => 'courier',
        ]);
    }

    protected function makeClickShipping(): Shipping
    {
        return Shipping::query()->firstOrcreate([
            'code' => 'click',
        ], [
            'title' => 'Test Click',
            'code'  => 'click',
        ]);
    }

    protected function makeShippings(): Collection
    {
        $this->makePickupShipping();
        $this->makeCourierShipping();
        $this->makeClickShipping();
        return Shipping::all();
    }

    protected function makeRandomShipping(): Shipping
    {
        $shippings = [
            $this->makePickupShipping(),
            $this->makeCourierShipping(),
            $this->makeClickShipping(),
        ];
        return fake()->randomElement($shippings);
    }

    protected function makeCodPayment(): Payment
    {
        return Payment::query()->firstOrcreate([
            'code' => 'cod',
        ], [
            'title' => 'Test Cash on delivery',
            'code'  => 'cod',
        ]);
    }

    protected function makeBalancePayment(): Payment
    {
        return Payment::query()->firstOrcreate([
            'code' => 'balance',
        ], [
            'title' => 'Test Balance',
            'code'  => 'balance',
        ]);
    }

    protected function makePayments(): Collection
    {
        $this->makeCodPayment();
        $this->makeBalancePayment();
        return Payment::all();
    }

    protected function makeRandomPayment(): Payment
    {
        $payments = [
            $this->makeCodPayment(),
            $this->makeBalancePayment(),
        ];
        return fake()->randomElement($payments);
    }

    protected function makeOrder(): Order
    {
        $user = User::factory()->create();
        $shipping = $this->makeRandomShipping();
        $payment = $this->makeRandomPayment();
        $order = Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        OrderContact::factory()->create([
            'order_id' => $order->id,
        ]);
        $products = Product::factory(2)->create();
        foreach ($products as $product) {
            OrderProduct::factory()->create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
            ]);
        }
        $orderProducts = OrderProduct::query()->where('order_id', $order->id)->get();
        $subTotal = 0;
        $discount = 0;
        foreach ($orderProducts as $orderProduct) {
            $subTotal += $orderProduct->sub_total;
            $discount += $orderProduct->discount;
        }
        $order->update([
            'sub_total' => $subTotal,
            'discount'  => $discount,
            'total'     => $subTotal + $order->delivery - $discount,
        ]);
        return $order->fresh();
    }

    protected function makeOrders(int $count = 1): Collection
    {
        $orderIds = [];
        for ($i = 0; $i < $count; ++$i) {
            $order = $this->makeOrder();
            $orderIds[] = $order->id;
        }
        return Order::query()->whereIn('id', $orderIds)->get();
    }
}
