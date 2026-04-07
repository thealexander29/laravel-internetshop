<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_edited_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAsSuperAdmin()->get($this->getEditUri($user->id));
        $response->assertOk();
        $response->assertViewIs('user.edit');
        $response->assertViewHas('user', $user);
        $response->assertSeeText('Редактировать пользователя');
        $response->assertSeeHtml($this->getUpdateUri($user->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('name');
        $response->assertSeeHtml('email');
        $response->assertSeeHtml('password');
        $response->assertSeeHtml('password_confirmation');
        $response->assertSeeHtml('surname');
        $response->assertSeeHtml('patronymic');
        $response->assertSeeHtml('age');
        $response->assertSeeHtml('address');
        $response->assertSeeHtml('gender');
        $response->assertSeeHtml('role');
        $response->assertSeeHtml('balance');
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($user->surname);
        $response->assertSeeHtml($user->patronymic);
        $response->assertSeeHtml($user->email);
        $response->assertSeeHtml($user->age);
        $response->assertSeeHtml($user->genderTitle);
        $response->assertSeeHtml(htmlspecialchars($user->address));
        $response->assertSeeHtml($user->role);
        $response->assertSeeHtml($user->balance);
    }

    public function test_a_user_cannot_be_edited_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->get($this->getEditUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_cannot_be_edited_by_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($user->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_cannot_be_edited_by_manager(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsManager()->get($this->getEditUri($user->id));
        $response->assertForbidden();
    }

    public function test_a_user_cannot_be_edited_by_admin(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($user->id));
        $response->assertForbidden();
    }

    public function test_a_user_with_auth_can_be_edited_by_manager(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create([
            'role' => User::ROLE_MANAGER,
        ]);
        $response = $this->actingAs($user)->get($this->getEditUri($user->id));
        $response->assertOk();
        $response->assertViewIs('user.edit');
        $response->assertViewHas('user', $user);
        $response->assertSeeText('Редактировать пользователя');
        $response->assertSeeHtml($this->getUpdateUri($user->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('name');
        $response->assertSeeHtml('email');
        $response->assertSeeHtml('password');
        $response->assertSeeHtml('password_confirmation');
        $response->assertSeeHtml('surname');
        $response->assertSeeHtml('patronymic');
        $response->assertSeeHtml('age');
        $response->assertSeeHtml('address');
        $response->assertSeeHtml('gender');
        $response->assertDontSeeHtml('name="role"');
        $response->assertDontSeeHtml('name="balance"');
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($user->surname);
        $response->assertSeeHtml($user->patronymic);
        $response->assertSeeHtml($user->email);
        $response->assertSeeHtml($user->age);
        $response->assertSeeHtml($user->genderTitle);
        $response->assertSeeHtml(htmlspecialchars($user->address));
    }

    public function test_a_user_with_auth_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);
        $response = $this->actingAs($user)->get($this->getEditUri($user->id));
        $response->assertOk();
        $response->assertViewIs('user.edit');
        $response->assertViewHas('user', $user);
        $response->assertSeeText('Редактировать пользователя');
        $response->assertSeeHtml($this->getUpdateUri($user->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('name');
        $response->assertSeeHtml('email');
        $response->assertSeeHtml('password');
        $response->assertSeeHtml('password_confirmation');
        $response->assertSeeHtml('surname');
        $response->assertSeeHtml('patronymic');
        $response->assertSeeHtml('age');
        $response->assertSeeHtml('address');
        $response->assertSeeHtml('gender');
        $response->assertDontSeeHtml('name="role"');
        $response->assertDontSeeHtml('name="balance"');
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($user->surname);
        $response->assertSeeHtml($user->patronymic);
        $response->assertSeeHtml($user->email);
        $response->assertSeeHtml($user->age);
        $response->assertSeeHtml($user->genderTitle);
        $response->assertSeeHtml(htmlspecialchars($user->address));
    }

    public function test_a_user_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsSuperAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsSuperAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
