<?php

namespace Tests\Feature\Shipping;

use App\Models\Product;
use App\Models\Shipping;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $shipping = Shipping::factory()->create();
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirect($this->getShowUri($shipping->id));
        $updatedShipping = Shipping::query()->find($shipping->id);
        $this->assertEquals($shipping->id, $updatedShipping->id);
        $this->assertEquals($data['title'], $updatedShipping->title);
        $this->assertEquals($data['code'], $updatedShipping->code);
    }

    public function test_a_shipping_cannot_be_updated_by_guest(): void
    {
        $shipping = Shipping::factory()->create();
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ];
        $response = $this->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_cannot_be_updated_by_user(): void
    {
        $shipping = Shipping::factory()->create();
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_with_empty_data_cannot_be_updated(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id));
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
    }

    public function test_a_shipping_with_empty_title_cannot_be_updated(): void
    {
        $shipping = Shipping::factory()->create();
        $data = [
            'shipping_id' => $shipping->id,
            'title'       => '',
            'code'        => $shipping->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_shipping_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $shipping = Shipping::factory()->create();
        $data = [
            'shipping_id' => $shipping->id,
            'title'       => 123,
            'code'        => $shipping->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_shipping_with_empty_code_cannot_be_updated(): void
    {
        $shipping = Shipping::factory()->create();
        $data = [
            'shipping_id' => $shipping->id,
            'title'       => $shipping->title,
            'code'        => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_shipping_with_invalid_type_of_code_cannot_be_updated(): void
    {
        $shipping = Shipping::factory()->create();
        $data = [
            'shipping_id' => $shipping->id,
            'title'       => $shipping->title,
            'code'        => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_shipping_with_invalid_value_of_code_cannot_be_updated(): void
    {
        Shipping::query()->create([
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ]);
        $shipping = Shipping::factory()->create();
        $data = [
            'shipping_id' => $shipping->id,
            'title'       => $shipping->title,
            'code'        => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($shipping->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_shipping_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_shipping_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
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
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_shipping_show_can_be_refreshed_after_update(): void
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
        $data = [
            'title' => 'Test shipping',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($showCacheKey));
    }
}
