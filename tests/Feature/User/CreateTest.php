<?php

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_created_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsSuperAdmin()->get($this->getCreateUri());
        $response->assertOk();
        $response->assertViewIs('user.create');
        $response->assertSeeText('Добавить пользователя');
        $response->assertSeeHtml($this->getStoreUri());
        $response->assertSeeHtml('Добавить');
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
    }

    public function test_a_user_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_cannot_be_created_by_manager(): void
    {
        $response = $this->actingAsManager()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_user_cannot_be_created_by_admin(): void
    {
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertForbidden();
    }
}
