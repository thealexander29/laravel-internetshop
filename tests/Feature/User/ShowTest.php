<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($user->id));
        $response->assertOk();
        $response->assertViewIs('user.show');
        $response->assertViewHas('user', $user);
        $response->assertSeeText($user->id);
        $response->assertSeeText($user->name);
        $response->assertSeeText($user->surname);
        $response->assertSeeText($user->patronymic);
        $response->assertSeeText($user->email);
        $response->assertSeeText($user->age);
        $response->assertSeeText($user->genderTitle);
        $response->assertSeeHtml(htmlspecialchars($user->address));
        $response->assertSeeText($user->role);
        $response->assertSeeText($user->balance);
        $response->assertSeeText($user->subscriptionTitles);
        $response->assertSeeText($user->created_at);
        $response->assertSeeText($user->updated_at);
        $response->assertSeeText($user->email_verified_at);
    }

    public function test_a_user_show_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->get($this->getShowUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_show_cannot_be_viewed_by_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_show_cannot_be_viewed_by_manager(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsManager()->get($this->getShowUri($user->id));
        $response->assertForbidden();
    }

    public function test_a_user_show_with_auth_can_be_viewed_by_manager(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeManagerUser();
        $response = $this->actingAs($user)->get($this->getShowUri($user->id));
        $response->assertOk();
        $response->assertViewIs('user.show');
        $response->assertViewHas('user', $user);
        $response->assertSeeText($user->id);
        $response->assertSeeText($user->name);
        $response->assertSeeText($user->surname);
        $response->assertSeeText($user->patronymic);
        $response->assertSeeText($user->email);
        $response->assertSeeText($user->age);
        $response->assertSeeText($user->genderTitle);
        $response->assertSeeHtml(htmlspecialchars($user->address));
        $response->assertSeeText($user->role);
        $response->assertSeeText($user->balance);
        $response->assertSeeText($user->subscriptionTitles);
        $response->assertSeeText($user->created_at);
        $response->assertSeeText($user->updated_at);
        $response->assertSeeText($user->email_verified_at);
    }

    public function test_a_user_show_can_be_viewed_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAsSuperAdmin()->get($this->getShowUri($user->id));
        $response->assertOk();
        $response->assertViewIs('user.show');
        $response->assertViewHas('user', $user);
        $response->assertSeeHtml($this->getEditUri($user->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($user->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($user->id);
        $response->assertSeeText($user->name);
        $response->assertSeeText($user->surname);
        $response->assertSeeText($user->patronymic);
        $response->assertSeeText($user->email);
        $response->assertSeeText($user->age);
        $response->assertSeeText($user->genderTitle);
        $response->assertSeeHtml(htmlspecialchars($user->address));
        $response->assertSeeText($user->role);
        $response->assertSeeText($user->balance);
        $response->assertSeeText($user->subscriptionTitles);
        $response->assertSeeText($user->created_at);
        $response->assertSeeText($user->updated_at);
        $response->assertSeeText($user->email_verified_at);
    }

    public function test_a_user_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
