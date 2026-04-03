<?php

namespace Tests\Feature\API\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_be_updated_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($data['name'], $updatedUser->name);
        $this->assertEquals($data['email'], $updatedUser->email);
        $response->assertExactJson([
            'data' => [
                'id'                 => $updatedUser->id,
                'name'               => $updatedUser->name,
                'surname'            => $updatedUser->surname,
                'patronymic'         => $updatedUser->patronymic,
                'email'              => $updatedUser->email,
                'age'                => $updatedUser->age,
                'gender'             => $updatedUser->gender,
                'genderTitle'        => $updatedUser->genderTitle,
                'address'            => $updatedUser->address,
                'balance'            => $updatedUser->balance,
                'genders'            => [
                    [
                        'id'    => User::GENDER_MALE,
                        'title' => 'Мужской',
                    ],
                    [
                        'id'    => User::GENDER_FEMALE,
                        'title' => 'Женский',
                    ],
                ],
                'subscriptions'      => $updatedUser->getSubscriptions(),
                'subscription_types' => $updatedUser->getSubscriptionTypes(),
            ],
        ]);
    }

    public function test_a_user_cannot_be_updated_by_guest(): void
    {
        User::factory()->create();
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->patchJson($this->getUpdateUri(), $data);
        $response->assertUnauthorized();
    }

    public function test_a_user_cannot_be_updated_by_not_verified_user(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $data = [
            'name'  => 'Test name',
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertForbidden();
    }

    public function test_a_user_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $data = [
            'name'       => 'Test name',
            'surname'    => 'Test surname',
            'patronymic' => 'Test patronymic',
            'email'      => 'test_email@test.ru',
            'age'        => 20,
            'gender'     => 1,
            'address'    => 'Test address',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($data['name'], $updatedUser->name);
        $this->assertEquals($data['email'], $updatedUser->email);
        $this->assertEquals($data['surname'], $updatedUser->surname);
        $this->assertEquals($data['patronymic'], $updatedUser->patronymic);
        $this->assertEquals($data['age'], $updatedUser->age);
        $this->assertEquals($data['gender'], $updatedUser->gender);
        $this->assertEquals($data['address'], $updatedUser->address);
        $response->assertExactJson([
            'data' => $this->makeJsonUser($updatedUser),
        ]);
    }

    public function test_a_user_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create([
            'name'       => 'Test name',
            'surname'    => 'Test surname',
            'patronymic' => 'Test patronymic',
            'email'      => 'test_email@test.ru',
            'age'        => 20,
            'gender'     => 1,
            'address'    => 'Test address',
        ]);
        $this->assertNotEmpty($user->surname);
        $this->assertNotEmpty($user->patronymic);
        $this->assertNotEmpty($user->age);
        $this->assertNotEmpty($user->address);
        $this->assertNotEmpty($user->gender);
        $data = [
            'name'       => $user->name,
            'surname'    => null,
            'patronymic' => null,
            'email'      => $user->email,
            'age'        => null,
            'gender'     => null,
            'address'    => null,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEmpty($updatedUser->surname);
        $this->assertEmpty($updatedUser->patronymic);
        $this->assertEmpty($updatedUser->age);
        $this->assertEmpty($updatedUser->address);
        $this->assertEmpty($updatedUser->gender);
        $response->assertExactJson([
            'data' => $this->makeJsonUser($updatedUser),
        ]);
    }

    public function test_a_user_with_empty_data_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'name',
            'email',
        ]);
    }

    public function test_a_user_with_empty_name_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => '',
            'email' => $user->email,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('name');
    }

    public function test_a_user_with_invalid_type_of_name_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => 123,
            'email' => $user->email,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('name');
    }

    public function test_a_user_with_invalid_type_of_surname_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'    => $user->name,
            'surname' => 123,
            'email'   => $user->email,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('surname');
    }

    public function test_a_user_with_invalid_type_of_patronymic_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'       => $user->name,
            'patronymic' => 123,
            'email'      => $user->email,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('patronymic');
    }

    public function test_a_user_with_empty_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => $user->name,
            'email' => '',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_a_user_with_invalid_type_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => $user->name,
            'email' => 123,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_a_user_with_invalid_value_format_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => $user->name,
            'email' => 'test_email',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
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
            'name'  => $user->name,
            'email' => 'test_email@test.ru',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('email');
    }

    public function test_a_user_with_invalid_type_of_age_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'  => $user->name,
            'email' => $user->email,
            'age'   => 'test_age',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('age');
    }

    public function test_a_user_with_invalid_type_of_gender_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'   => $user->name,
            'email'  => $user->email,
            'gender' => 'test_gender',
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('gender');
    }

    public function test_a_user_with_invalid_type_of_address_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'name'    => $user->name,
            'email'   => $user->email,
            'address' => 123,
        ];
        $response = $this->actingAs($user)->patchJson($this->getUpdateUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('address');
    }
}
