<?php

namespace Tests\Feature\Payment;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_payment',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $payment = Payment::query()->first();
        $this->assertEquals($data['title'], $payment->title);
        $this->assertEquals($data['code'], $payment->code);
    }

    public function test_a_payment_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_payment',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test payment',
            'code'  => 'test_payment',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
            'code'  => 'test_payment',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
            'code'  => 'test_payment',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_with_empty_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test payment',
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_with_invalid_type_of_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test payment',
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_payment_with_invalid_value_of_code_cannot_be_stored(): void
    {
        Payment::query()->create([
            'title' => 'Test payment',
            'code'  => 'test_payment',
        ]);
        $data = [
            'title' => 'Test payment 2',
            'code'  => 'test_payment',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }
}
