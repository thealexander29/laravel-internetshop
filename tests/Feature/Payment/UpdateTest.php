<?php

namespace Tests\Feature\Payment;

use App\Models\Payment;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $payment = Payment::factory()->create();
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirect($this->getShowUri($payment->id));
        $updatedPayment = Payment::query()->find($payment->id);
        $this->assertEquals($payment->id, $updatedPayment->id);
        $this->assertEquals($data['title'], $updatedPayment->title);
        $this->assertEquals($data['code'], $updatedPayment->code);
    }

    public function test_a_payment_cannot_be_updated_by_guest(): void
    {
        $payment = Payment::factory()->create();
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_code',
        ];
        $response = $this->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_cannot_be_updated_by_user(): void
    {
        $payment = Payment::factory()->create();
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_with_empty_data_cannot_be_updated(): void
    {
        $payment = Payment::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id));
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
    }

    public function test_a_payment_with_empty_title_cannot_be_updated(): void
    {
        $payment = Payment::factory()->create();
        $data = [
            'payment_id' => $payment->id,
            'title'      => '',
            'code'       => $payment->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_payment_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $payment = Payment::factory()->create();
        $data = [
            'payment_id' => $payment->id,
            'title'      => 123,
            'code'       => $payment->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_payment_with_empty_code_cannot_be_updated(): void
    {
        $payment = Payment::factory()->create();
        $data = [
            'payment_id' => $payment->id,
            'title'      => $payment->title,
            'code'       => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_payment_with_invalid_type_of_code_cannot_be_updated(): void
    {
        $payment = Payment::factory()->create();
        $data = [
            'payment_id' => $payment->id,
            'title'      => $payment->title,
            'code'       => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_payment_with_invalid_value_of_code_cannot_be_updated(): void
    {
        Payment::query()->create([
            'title' => 'Test payment',
            'code'  => 'test_code',
        ]);
        $payment = Payment::factory()->create();
        $data = [
            'payment_id' => $payment->id,
            'title'      => $payment->title,
            'code'       => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($payment->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_payment_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_payment_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test payment',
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
            'title' => 'Test payment',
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
        $showCacheKey = $this->getShowCacheKey($payment->id);
        $this->assertFalse(Cache::has($showCacheKey));
        $responseApi = $this->postJson($this->getApiCartIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showCacheKey));
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($showCacheKey));
    }
}
