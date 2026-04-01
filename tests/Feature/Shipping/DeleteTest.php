<?php

namespace Tests\Feature\Shipping;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $shipping = Shipping::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($shipping->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_cannot_be_deleted_by_guest(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->delete($this->getDeleteUri($shipping->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_shipping_cannot_be_deleted_by_user(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($shipping->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_shipping_with_relation_to_the_order_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        Order::factory()->create([
            'user_id'        => $user->id,
            'shipping_id'    => $shipping->id,
            'payment_id'     => $payment->id,
            'status'         => 'created',
            'payment_status' => 'not_paid',
        ]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($shipping->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_a_shipping_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_shipping_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_shipping_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $dataApi = [
            'cart'        => [
                ['id' => $product->id, 'qty' => 1],
            ],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiCartIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_shipping_show_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $dataApi = [
            'cart'        => [
                ['id' => $product->id, 'qty' => 1],
            ],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $showCacheKey = $this->getShowCacheKey($shipping->id);
        $this->assertFalse(Cache::has($showCacheKey));
        $responseApi = $this->postJson($this->getApiCartIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($product->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showCacheKey));
    }
}
