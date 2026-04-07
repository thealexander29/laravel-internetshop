<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_stored_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
        $user = User::query()->find(2);
        $this->assertEquals($data['name'], $user->name);
        $this->assertEquals($data['email'], $user->email);
        $this->assertTrue(Hash::check($data['password'], $user->password));
    }

    public function test_a_user_cannot_be_stored_by_guest(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_user_cannot_be_stored_by_user(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_stored_by_manager(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsManager()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_stored_by_admin(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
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
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
        $user = User::query()->find(2);
        $this->assertEquals($data['name'], $user->name);
        $this->assertEquals($data['email'], $user->email);
        $this->assertTrue(Hash::check($data['password'], $user->password));
        $this->assertEquals($data['surname'], $user->surname);
        $this->assertEquals($data['patronymic'], $user->patronymic);
        $this->assertEquals($data['age'], $user->age);
        $this->assertEquals($data['address'], $user->address);
        $this->assertEquals($data['gender'], $user->gender);
        $this->assertEquals($data['role'], $user->role);
        $this->assertEquals($data['balance'], $user->balance);
    }

    public function test_a_user_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['name', 'email', 'password']);
        $response->assertInvalid('name');
        $response->assertInvalid('email');
        $response->assertInvalid('password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_empty_name_cannot_be_stored(): void
    {
        $data = [
            'name'                  => '',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('name');
        $response->assertInvalid('name');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_name_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 123,
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('name');
        $response->assertInvalid('name');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_empty_email_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => '',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_email_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 123,
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_format_of_email_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_unique_of_email_cannot_be_stored(): void
    {
        User::query()->create([
            'name'     => 'Test name',
            'email'    => 'test_email@test.ru',
            'password' => 'test_password',
        ]);
        $data = [
            'name'                  => 'Test name 2',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test_password',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('email');
        $response->assertInvalid('email');
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_empty_password_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => '',
            'password_confirmation' => '',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_password_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 123123123,
            'password_confirmation' => 123123123,
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_length_of_password_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test',
            'password_confirmation' => 'test',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_confirmation_of_password_cannot_be_stored(): void
    {
        $data = [
            'name'                  => 'Test name',
            'email'                 => 'test_email@test.ru',
            'password'              => 'test_password',
            'password_confirmation' => 'test',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('password');
        $response->assertInvalid('password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_surname_cannot_be_stored(): void
    {
        $data = [
            'name'    => 'Test name',
            'email'   => 'test_email@test.ru',
            'surname' => 123,
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('surname');
        $response->assertInvalid('surname');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_patronymic_cannot_be_stored(): void
    {
        $data = [
            'name'       => 'Test name',
            'email'      => 'test_email@test.ru',
            'patronymic' => 123,
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('patronymic');
        $response->assertInvalid('patronymic');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_age_cannot_be_stored(): void
    {
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
            'age'   => 'test_age',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('age');
        $response->assertInvalid('age');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_address_cannot_be_stored(): void
    {
        $data = [
            'name'    => 'Test name',
            'email'   => 'test_email@test.ru',
            'address' => 123,
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('address');
        $response->assertInvalid('address');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_gender_cannot_be_stored(): void
    {
        $data = [
            'name'   => 'Test name',
            'email'  => 'test_email@test.ru',
            'gender' => 'test_gender',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('gender');
        $response->assertInvalid('gender');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_role_cannot_be_stored(): void
    {
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
            'role'  => 123,
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('role');
        $response->assertInvalid('role');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_balance_cannot_be_stored(): void
    {
        $data = [
            'name'    => 'Test name',
            'email'   => 'test_email@test.ru',
            'balance' => 'test_balance',
        ];
        $response = $this->actingAsSuperAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('balance');
        $response->assertInvalid('balance');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }
}
