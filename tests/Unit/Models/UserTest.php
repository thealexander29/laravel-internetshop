<?php

namespace Tests\Unit\Models;

use App\Http\Filters\UserFilter;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductReview;
use App\Models\Shipping;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Models\User;
use App\Models\Product;
use App\Services\User\UserService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection as SupportCollection;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_is_model(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(User::class, $user);
    }

    public function test_a_user_can_get_service(): void
    {
        $user = User::factory()->create();
        $userService = $user->getService();
        $this->assertInstanceOf(UserService::class, $userService);
    }

    public function test_a_model_user_can_get_filter(): void
    {
        $userFilter = User::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(UserFilter::class, $userFilter);
    }

    public function test_a_model_user_can_get_genders(): void
    {
        $genders = [
            User::GENDER_MALE   => 'Мужской',
            User::GENDER_FEMALE => 'Женский',
        ];
        $this->assertEquals($genders, User::getGenders());
    }

    public function test_a_model_user_can_get_genders_collection(): void
    {
        $genders = collect([
            (object)[
                'id'    => User::GENDER_MALE,
                'title' => 'Мужской',
            ], (object)[
                'id'    => User::GENDER_FEMALE,
                'title' => 'Женский',
            ],
        ]);
        $this->assertEquals($genders, User::getGendersCollection());
        $this->assertInstanceOf(SupportCollection::class, User::getGendersCollection());
    }

    public function test_a_user_can_get_gender_title_attribute(): void
    {
        $user = User::factory()->create(['gender' => 1]);
        $user2 = User::factory()->create(['gender' => 2]);
        $this->assertEquals('Мужской', $user->genderTitle);
        $this->assertEquals('Женский', $user2->genderTitle);
    }

    public function test_a_model_user_can_get_roles(): void
    {
        $roles = [
            User::ROLE_USER       => User::ROLE_USER,
            User::ROLE_MANAGER    => User::ROLE_MANAGER,
            User::ROLE_ADMIN      => User::ROLE_ADMIN,
            User::ROLE_SUPERADMIN => User::ROLE_SUPERADMIN,
        ];
        $this->assertEquals($roles, User::getRoles());
    }

    public function test_a_model_user_can_get_default_role(): void
    {
        $this->assertEquals(User::ROLE_USER, User::getDefaultRole());
    }

    public function test_a_user_can_check_is_super_admin_attribute(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $user2 = User::factory()->create(['role' => User::ROLE_USER]);
        $this->assertTrue($user->isSuperAdmin());
        $this->assertFalse($user2->isSuperAdmin());
    }

    public function test_a_user_can_check_is_admin_attribute(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user2 = User::factory()->create(['role' => User::ROLE_USER]);
        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user2->isAdmin());
    }

    public function test_a_user_can_check_is_manager_attribute(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MANAGER]);
        $user2 = User::factory()->create(['role' => User::ROLE_USER]);
        $this->assertTrue($user->isManager());
        $this->assertFalse($user2->isManager());
    }

    public function test_a_user_can_increase_balance_attribute(): void
    {
        $user = User::factory()->create(['balance' => 100]);
        $user->increaseBalance(20);
        $user->fresh();
        $this->assertEquals(120, $user->balance);
    }

    public function test_a_user_can_decrease_balance_attribute(): void
    {
        $user = User::factory()->create(['balance' => 100]);
        $user->decreaseBalance(20);
        $user->fresh();
        $this->assertEquals(80, $user->balance);
    }

    public function test_a_user_can_get_subscriptions(): void
    {
        $user = User::factory()->create();
        $subscriptionType = SubscriptionType::factory()->create();
        $subscriptionType2 = SubscriptionType::factory()->create();
        Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType->id,
        ]);
        Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType2->id,
        ]);
        $subscriptions = Subscription::query()->where('email', $user->email)->get();
        $this->assertEquals(
            $subscriptions->pluck('code')->toArray(),
            $user->getSubscriptions()->values()->toArray()
        );
        $this->assertInstanceOf(SupportCollection::class, $user->getSubscriptions());
    }

    public function test_a_user_can_get_subscription_types(): void
    {
        $user = User::factory()->create();
        SubscriptionType::factory(2)->create();
        $subscriptionTypes = SubscriptionType::all();
        $this->assertEquals(
            $subscriptionTypes->pluck('title')->toArray(),
            $user->getSubscriptionTypes()->values()->toArray()
        );
        $this->assertInstanceOf(SupportCollection::class, $user->getSubscriptionTypes());
    }

    public function test_a_user_can_get_subscription_titles_attribute(): void
    {
        $user = User::factory()->create();
        $subscriptionType = SubscriptionType::factory()->create();
        $subscriptionType2 = SubscriptionType::factory()->create();
        Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType->id,
        ]);
        Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType2->id,
        ]);
        $subscriptionTitles = implode(', ', [
            $subscriptionType->title,
            $subscriptionType2->title,
        ]);
        $this->assertEquals($subscriptionTitles, $user->subscriptionTitles);
    }

    public function test_a_user_has_orders(): void
    {
        $user = User::factory()->create();
        $shipping = Shipping::factory()->create(['code' => 'pickup']);
        $payment = Payment::factory()->create(['code' => 'cod']);
        Order::factory(2)->create([
            'user_id'     => $user->id,
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ]);
        $orders = Order::query()->where('user_id', $user->id)->get();
        $this->assertEquals($orders, $user->orders);
        $this->assertInstanceOf(Collection::class, $user->orders);
    }

    public function test_a_user_has_product_reviews(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        ProductReview::factory(2)->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $productReviews = ProductReview::query()->where('user_id', $user->id)->get();
        $this->assertEquals($productReviews, $user->productReviews);
        $this->assertInstanceOf(Collection::class, $user->productReviews);
    }
}
