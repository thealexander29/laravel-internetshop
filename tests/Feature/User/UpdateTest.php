<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_updated_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getShowUri($user->id));
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($data['name'], $updatedUser->name);
        $this->assertEquals($data['email'], $updatedUser->email);
    }

    public function test_a_user_cannot_be_updated_by_guest(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_cannot_be_updated_by_user(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_cannot_be_updated_by_manager(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAsManager()->patch($this->getUpdateUri($user->id), $data);
        $response->assertForbidden();
    }

    public function test_a_user_cannot_be_updated_by_admin(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertForbidden();
    }

    public function test_a_user_with_auth_can_be_updated_by_manager(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeManagerUser();
        $data = [
            'name'    => 'Test name',
            'email'   => 'test_email@test.ru',
            'role'    => User::ROLE_SUPERADMIN,
            'balance' => 1_000_000,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getShowUri($user->id));
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($data['name'], $updatedUser->name);
        $this->assertEquals($data['email'], $updatedUser->email);
        $this->assertEquals(User::ROLE_MANAGER, $updatedUser->role);
        $this->assertEquals(0, $updatedUser->balance);
    }

    public function test_a_user_with_auth_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = $this->makeAdminUser();
        $data = [
            'name'    => 'Test name',
            'email'   => 'test_email@test.ru',
            'role'    => User::ROLE_SUPERADMIN,
            'balance' => 1_000_000,
        ];
        $response = $this->actingAs($user)->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getShowUri($user->id));
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($data['name'], $updatedUser->name);
        $this->assertEquals($data['email'], $updatedUser->email);
        $this->assertEquals(User::ROLE_ADMIN, $updatedUser->role);
        $this->assertEquals(0, $updatedUser->balance);
    }

    public function test_a_user_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
            'surname'               => 'Test surname',
            'patronymic'            => 'Test patronymic',
            'age'                   => 20,
            'address'               => 'Test address',
            'gender'                => 1,
            'role'                  => 'manager',
            'balance'               => 100,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getShowUri($user->id));
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($data['name'], $updatedUser->name);
        $this->assertEquals($data['email'], $updatedUser->email);
        $this->assertTrue(Hash::check($data['password'], $updatedUser->password));
        $this->assertEquals($data['surname'], $updatedUser->surname);
        $this->assertEquals($data['patronymic'], $updatedUser->patronymic);
        $this->assertEquals($data['age'], $updatedUser->age);
        $this->assertEquals($data['address'], $updatedUser->address);
        $this->assertEquals($data['gender'], $updatedUser->gender);
        $this->assertEquals($data['role'], $updatedUser->role);
        $this->assertEquals($data['balance'], $updatedUser->balance);
    }

    public function test_a_user_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $user = User::factory()->create([
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'surname'               => 'Test surname',
            'patronymic'            => 'Test patronymic',
            'age'                   => 20,
            'address'               => 'Test address',
            'gender'                => 1,
            'role'                  => 'manager',
            'balance'               => 100,
        ]);
        $this->assertNotEmpty($user->surname);
        $this->assertNotEmpty($user->patronymic);
        $this->assertNotEmpty($user->age);
        $this->assertNotEmpty($user->address);
        $this->assertNotEmpty($user->gender);
        $this->assertNotEquals(User::getDefaultRole(), $user->role);
        $this->assertNotEmpty($user->balance);
        $data = [
            'user_id'                => $user->id,
            'name'                   => $user->name,
            'email'                  => $user->email,
            'password'               => null,
            'surname'                => null,
            'patronymic'             => null,
            'age'                    => null,
            'address'                => null,
            'gender'                 => null,
            'role'                   => null,
            'balance'                => null,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getShowUri($user->id));
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($user->password, $updatedUser->password);
        $this->assertEmpty($updatedUser->surname);
        $this->assertEmpty($updatedUser->patronymic);
        $this->assertEmpty($updatedUser->age);
        $this->assertEmpty($updatedUser->address);
        $this->assertEmpty($updatedUser->gender);
        $this->assertEquals(User::getDefaultRole(), $updatedUser->role);
        $this->assertEmpty($updatedUser->balance);
    }

    public function test_a_user_with_empty_data_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id));
        $response->assertRedirectBackWithErrors(['name', 'email']);
        $response->assertInvalid('name');
        $response->assertInvalid('email');
    }

    public function test_a_user_with_empty_name_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => '',
            'email'   => $user->email,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('name');
        $response->assertInvalid('name');
    }

    public function test_a_user_with_invalid_type_of_name_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => 123,
            'email'   => $user->email,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('name');
        $response->assertInvalid('name');
    }

    public function test_a_user_with_empty_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => '',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_a_user_with_invalid_type_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => 123,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_a_user_with_invalid_value_format_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => 'test_email',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_a_user_with_invalid_value_unique_of_email_cannot_be_updated(): void
    {
        User::query()->create([
            'name'     => 'Test name',
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => 'test_email@test.ru',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
    }

    public function test_a_user_with_invalid_type_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id'               => $user->id,
            'name'                  => $user->name,
            'email'                 => $user->email,
            'password'              => 123123123,
            'password_confirmation' => 123123123,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
    }

    public function test_a_user_with_invalid_value_length_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id'               => $user->id,
            'name'                  => $user->name,
            'email'                 => $user->email,
            'password'              => 'test',
            'password_confirmation' => 'test',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
    }

    public function test_a_user_with_invalid_value_confirmation_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id'               => $user->id,
            'name'                  => $user->name,
            'email'                 => $user->email,
            'password'              => 'test_password',
            'password_confirmation' => 'test',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
    }

    public function test_a_user_with_invalid_type_of_surname_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'surname' => 123,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('surname');
        $response->assertInvalid('surname');
    }

    public function test_a_user_with_invalid_type_of_patronymic_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id'    => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'patronymic' => 123,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('patronymic');
        $response->assertInvalid('patronymic');
    }

    public function test_a_user_with_invalid_type_of_age_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'age'     => 'test_age',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('age');
        $response->assertInvalid('age');
    }

    public function test_a_user_with_invalid_type_of_address_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'address' => 123,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('address');
        $response->assertInvalid('address');
    }

    public function test_a_user_with_invalid_type_of_gender_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'gender'  => 'test_gender',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('gender');
        $response->assertInvalid('gender');
    }

    public function test_a_user_with_invalid_type_of_role_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'role'    => 123,
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('role');
        $response->assertInvalid('role');
    }

    public function test_a_user_with_invalid_type_of_balance_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'balance' => 'test_balance',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('balance');
        $response->assertInvalid('balance');
    }

    public function test_a_user_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_user_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAsSuperAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
