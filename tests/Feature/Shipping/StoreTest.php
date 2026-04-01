<?php

namespace Tests\Feature\Shipping;

use App\Models\Product;
use App\Models\Shipping;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_shipping',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $shipping = Shipping::query()->first();
        $this->assertEquals($data['title'], $shipping->title);
        $this->assertEquals($data['code'], $shipping->code);
    }

    public function test_a_shipping_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_shipping',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_shipping',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
            'code'  => 'test_shipping',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
            'code'  => 'test_shipping',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_with_empty_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test shipping',
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_with_invalid_type_of_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test shipping',
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_shipping_with_invalid_value_of_code_cannot_be_stored(): void
    {
        Shipping::query()->create([
            'title' => 'Test shipping',
            'code'  => 'test_shipping',
        ]);
        $data = [
            'title' => 'Test shipping 2',
            'code'  => 'test_shipping',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_shipping_index_can_be_refreshed_after_update(): void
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
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_shipping',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }
}
