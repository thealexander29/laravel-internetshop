<?php

namespace Tests\Feature\Main;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_main_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeAdminUser();
        User::factory()->count(5)->create();
        Product::factory()->count(7)->create();
        ProductReview::factory()->count(8)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(9)->create();
        $orderCount = Order::count();
        $productCount = Product::count();
        $userCount = User::count();
        $productReviewCount = ProductReview::count();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('main.index');
        $response->assertSeeText('Главная');
        $response->assertSeeHtml($this->getAdminIndexUri());
        $response->assertSeeHtml("data-order=\"{$orderCount}\"");
        $response->assertSeeHtml("data-product=\"{$productCount}\"");
        $response->assertSeeHtml("data-user=\"{$userCount}\"");
        $response->assertSeeHtml("data-product_review=\"{$productReviewCount}\"");
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($this->getAdminProfileUri($user->id));
        $response->assertSeeText('Профиль');
        $response->assertSeeHtml($this->getAdminLogoutUri());
        $response->assertSeeHtml('Выйти');
        $response->assertSeeHtml("data-route=\"banner.index\"");
        $response->assertSeeHtml("data-route=\"category.index\"");
        $response->assertSeeHtml("data-route=\"color.index\"");
        $response->assertSeeHtml("data-route=\"group.index\"");
        $response->assertSeeHtml("data-route=\"mail.index\"");
        $response->assertSeeHtml("data-route=\"menu.index\"");
        $response->assertSeeHtml("data-route=\"order.index\"");
        $response->assertSeeHtml("data-route=\"page.index\"");
        $response->assertSeeHtml("data-route=\"payment.index\"");
        $response->assertSeeHtml("data-route=\"product.index\"");
        $response->assertSeeHtml("data-route=\"product_review.index\"");
        $response->assertSeeHtml("data-route=\"shipping.index\"");
        $response->assertSeeHtml("data-route=\"subscription.index\"");
        $response->assertSeeHtml("data-route=\"subscription_type.index\"");
        $response->assertSeeHtml("data-route=\"tag.index\"");
        $response->assertSeeHtml("data-route=\"user.index\"");
        $response->assertSeeText("Client");
        $response->assertSeeText("Telescope");
        $response->assertSeeText("Swagger");
        $response->assertSeeText("GitHub");
        $response->assertSeeHtml("/admin/telescope");
        $response->assertSeeHtml("/api/documentation");
    }

    public function test_a_main_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_main_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_main_index_can_be_viewed_by_manager(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeManagerUser();
        User::factory()->count(5)->create();
        Product::factory()->count(7)->create();
        ProductReview::factory()->count(8)->create();
        Shipping::factory()->count(3)->create();
        Payment::factory()->count(2)->create();
        Order::factory()->count(9)->create();
        $orderCount = Order::count();
        $productCount = Product::count();
        $userCount = User::count();
        $productReviewCount = ProductReview::count();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('main.index');
        $response->assertSeeText('Главная');
        $response->assertSeeHtml($this->getAdminIndexUri());
        $response->assertSeeHtml("data-order=\"{$orderCount}\"");
        $response->assertSeeHtml("data-product=\"{$productCount}\"");
        $response->assertSeeHtml("data-user=\"{$userCount}\"");
        $response->assertSeeHtml("data-product_review=\"{$productReviewCount}\"");
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($this->getAdminProfileUri($user->id));
        $response->assertSeeText('Профиль');
        $response->assertSeeHtml($this->getAdminLogoutUri());
        $response->assertSeeHtml('Выйти');
        $response->assertSeeHtml("data-route=\"banner.index\"");
        $response->assertSeeHtml("data-route=\"category.index\"");
        $response->assertSeeHtml("data-route=\"color.index\"");
        $response->assertSeeHtml("data-route=\"group.index\"");
        $response->assertSeeHtml("data-route=\"mail.index\"");
        $response->assertSeeHtml("data-route=\"menu.index\"");
        $response->assertSeeHtml("data-route=\"order.index\"");
        $response->assertSeeHtml("data-route=\"page.index\"");
        $response->assertSeeHtml("data-route=\"payment.index\"");
        $response->assertSeeHtml("data-route=\"product.index\"");
        $response->assertSeeHtml("data-route=\"product_review.index\"");
        $response->assertSeeHtml("data-route=\"shipping.index\"");
        $response->assertSeeHtml("data-route=\"subscription.index\"");
        $response->assertSeeHtml("data-route=\"subscription_type.index\"");
        $response->assertSeeHtml("data-route=\"tag.index\"");
        $response->assertDontSeeHtml("data-route=\"user.index\"");
        $response->assertSeeText("Client");
        $response->assertSeeText("Telescope");
        $response->assertSeeText("Swagger");
        $response->assertSeeText("GitHub");
        $response->assertSeeHtml("/admin/telescope");
        $response->assertSeeHtml("/api/documentation");
    }

    public function test_a_main_index_with_empty_count_entities_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeAdminUser();
        $response = $this->actingAs($user)->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('main.index');
        $response->assertSeeText('Главная');
        $response->assertSeeHtml("data-order=\"0\"");
        $response->assertSeeHtml("data-product=\"0\"");
        $response->assertSeeHtml("data-user=\"1\"");
        $response->assertSeeHtml("data-product_review=\"0\"");
    }
}
