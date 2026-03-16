<?php

namespace Tests\Feature\User;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_deleted_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $actingUser = $this->makeSuperAdminUser();
        $user = User::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_deleted_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_deleted_by_user(): void
    {
        $actingUser = $this->makeUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_cannot_be_deleted_by_manager(): void
    {
        $actingUser = $this->makeManagerUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_cannot_be_deleted_by_admin(): void
    {
        $actingUser = $this->makeAdminUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_auth_can_be_deleted_by_manager(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeManagerUser();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAs($user)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_user_with_auth_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeAdminUser();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAs($user)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_user_with_relation_to_the_order_cannot_be_deleted(): void
    {
        $actingUser = $this->makeSuperAdminUser();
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
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_a_user_with_relation_to_the_product_review_can_be_deleted(): void
    {
        $this->withoutExceptionHandling();
        $actingUser = $this->makeSuperAdminUser();
        Product::factory()->create();
        $user = User::factory()->create();
        ProductReview::factory()->create(['user_id' => $user->id]);
        $this->assertDatabaseCount(self::DATABASE, 2);
        $this->assertDatabaseCount('product_reviews', 1);
        $response = $this->actingAs($actingUser)->delete($this->getDeleteUri($user->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_a_user_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsSuperAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsSuperAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
