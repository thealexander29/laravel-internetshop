<?php

namespace Tests\Feature\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $users = User::factory(9)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeText($users->pluck('id')->toArray());
        $response->assertSeeText($users->pluck('name')->toArray());
        $response->assertSeeText($users->pluck('surname')->toArray());
        $response->assertSeeText($users->pluck('patronymic')->toArray());
        $response->assertSeeText($users->pluck('email')->toArray());
        $response->assertSeeText($users->pluck('role')->toArray());
        $response->assertSeeText($users->pluck('balance')->toArray());
        $response->assertSeeText($users->pluck('created_at')->toArray());
        $response->assertSeeText($users->pluck('updated_at')->toArray());
        $response->assertSeeText($users->pluck('email_verified_at')->toArray());
    }

    public function test_a_user_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_user_index_cannot_be_viewed_by_manager(): void
    {
        $response = $this->actingAsManager()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_user_index_can_be_viewed_by_super_admin(): void
    {
        $this->withoutExceptionHandling();
        $users = User::factory(9)->create();
        $response = $this->actingAsSuperAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($users->pluck('id')->toArray());
        $response->assertSeeText($users->pluck('name')->toArray());
        $response->assertSeeText($users->pluck('surname')->toArray());
        $response->assertSeeText($users->pluck('patronymic')->toArray());
        $response->assertSeeText($users->pluck('email')->toArray());
        $response->assertSeeText($users->pluck('role')->toArray());
        $response->assertSeeText($users->pluck('balance')->toArray());
        $response->assertSeeText($users->pluck('created_at')->toArray());
        $response->assertSeeText($users->pluck('updated_at')->toArray());
        $response->assertSeeText($users->pluck('email_verified_at')->toArray());
    }

    public function test_a_user_index_with_empty_users_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'id' => 10,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_user_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory(20)->create();
        $page = 1;
        $perPage = 1;
        $sort = 'name';
        $order = 'asc';
        $user = User::query()->find(5);
        $createdDate = date('Y-m-d', $user->created_at->timestamp);
        $updatedDate = date('Y-m-d', $user->updated_at->timestamp);
        $emailVerifiedDate = date('Y-m-d', $user->email_verified_at->timestamp);
        $data = [
            'page'              => $page,
            'per_page'          => $perPage,
            'sort'              => $sort,
            'order'             => $order,
            'id'                => $user->id,
            'name'              => $user->name,
            'surname'           => $user->surname,
            'patronymic'        => $user->patronymic,
            'email'             => $user->email,
            'roles'             => [$user->role],
            'balances'          => [$user->balance, $user->balance],
            'created_at'        => [$createdDate, $createdDate],
            'updated_at'        => [$updatedDate, $updatedDate],
            'email_verified_at' => [$emailVerifiedDate, $emailVerifiedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $filter = User::getFilter($data);
        $users = User::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($users->pluck('id')->toArray(), [$user->id]);
        $response->assertSeeText($users->pluck('id')->toArray());
        $response->assertSeeText($users->pluck('name')->toArray());
        $response->assertSeeText($users->pluck('surname')->toArray());
        $response->assertSeeText($users->pluck('patronymic')->toArray());
        $response->assertSeeText($users->pluck('email')->toArray());
        $response->assertSeeText($users->pluck('role')->toArray());
        $response->assertSeeText($users->pluck('balance')->toArray());
        $response->assertSeeText($users->pluck('created_at')->toArray());
        $response->assertSeeText($users->pluck('updated_at')->toArray());
        $response->assertSeeText($users->pluck('email_verified_at')->toArray());
    }

    public function test_a_user_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory(20)->create();
        $page = 2;
        $perPage = 5;
        $sort = 'id';
        $order = 'desc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $users = User::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($users->pluck('id')->toArray());
        $response->assertSeeText($users->pluck('name')->toArray());
    }

    public function test_a_user_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        User::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        User::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        User::factory(20)->create();
        $page = 1;
        $perPage = 10;
        $sort = 'name';
        $order = 'asc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $users = User::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($users->pluck('id')->toArray());
        $response->assertSeeTextInOrder($users->pluck('name')->toArray());
    }

    public function test_a_user_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        User::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        User::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $this->assertNotEquals($user->id, $anotherUser->id);
        $data = [
            'id' => $user->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$user->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUser->id}\"");
    }

    public function test_a_user_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_name_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['name' => 'Test user']);
        $user2 = User::factory()->create(['name' => 'Test user 2']);
        $anotherUser = User::factory()->create(['name' => 'Test another user']);
        $this->assertNotEquals($user->name, $anotherUser->name);
        $data = [
            'name' => $user->name,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$user->id}\"");
        $response->assertSeeHtml("data-name=\"{$user->name}\"");
        $response->assertSeeHtml("data-id=\"{$user2->id}\"");
        $response->assertSeeHtml("data-name=\"{$user2->name}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUser->id}\"");
        $response->assertDontSeeHtml("data-name=\"{$anotherUser->name}\"");
    }

    public function test_a_user_index_with_invalid_types_of_name_cannot_be_viewed(): void
    {
        $data = [
            'name' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_surname_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['surname' => 'Test user']);
        $user2 = User::factory()->create(['surname' => 'Test user 2']);
        $anotherUser = User::factory()->create(['surname' => 'Test another user']);
        $this->assertNotEquals($user->surname, $anotherUser->surname);
        $data = [
            'surname' => $user->surname,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$user->id}\"");
        $response->assertSeeHtml("data-surname=\"{$user->surname}\"");
        $response->assertSeeHtml("data-id=\"{$user2->id}\"");
        $response->assertSeeHtml("data-surname=\"{$user2->surname}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUser->id}\"");
        $response->assertDontSeeHtml("data-surname=\"{$anotherUser->surname}\"");
    }

    public function test_a_user_index_with_invalid_types_of_surname_cannot_be_viewed(): void
    {
        $data = [
            'surname' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_patronymic_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['patronymic' => 'Test user']);
        $user2 = User::factory()->create(['patronymic' => 'Test user 2']);
        $anotherUser = User::factory()->create(['patronymic' => 'Test another user']);
        $this->assertNotEquals($user->patronymic, $anotherUser->patronymic);
        $data = [
            'patronymic' => $user->patronymic,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$user->id}\"");
        $response->assertSeeHtml("data-patronymic=\"{$user->patronymic}\"");
        $response->assertSeeHtml("data-id=\"{$user2->id}\"");
        $response->assertSeeHtml("data-patronymic=\"{$user2->patronymic}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUser->id}\"");
        $response->assertDontSeeHtml("data-patronymic=\"{$anotherUser->patronymic}\"");
    }

    public function test_a_user_index_with_invalid_types_of_patronymic_cannot_be_viewed(): void
    {
        $data = [
            'patronymic' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_email_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['email' => 'test_user@test.ru']);
        $user2 = User::factory()->create(['email' => 'test_user@test.ru2']);
        $anotherUser = User::factory()->create(['email' => 'test_another_user@test.ru']);
        $this->assertNotEquals($user->email, $anotherUser->email);
        $data = [
            'email' => $user->email,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$user->id}\"");
        $response->assertSeeHtml("data-email=\"{$user->email}\"");
        $response->assertSeeHtml("data-id=\"{$user2->id}\"");
        $response->assertSeeHtml("data-email=\"{$user2->email}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUser->id}\"");
        $response->assertDontSeeHtml("data-email=\"{$anotherUser->email}\"");
    }

    public function test_a_user_index_with_invalid_types_of_email_cannot_be_viewed(): void
    {
        $data = [
            'email' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_roles_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create(['role' => 'manager']);
        $user2 = User::factory()->create(['role' => 'admin']);
        $anotherUser = User::factory()->create(['role' => 'user']);
        $this->assertNotEquals($user->role, $anotherUser->role);
        $this->assertNotEquals($user2->role, $anotherUser->role);
        $data = [
            'roles' => [$user->role, $user2->role],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$user->id}\"");
        $response->assertSeeHtml("data-role=\"{$user->role}\"");
        $response->assertSeeHtml("data-id=\"{$user2->id}\"");
        $response->assertSeeHtml("data-role=\"{$user2->role}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUser->id}\"");
        $response->assertDontSeeHtml("data-role=\"{$anotherUser->role}\"");
    }

    public function test_a_user_index_with_invalid_types_of_roles_cannot_be_viewed(): void
    {
        $data = [
            'roles' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_balance_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherUserMin = User::factory()->create(['balance' => 100]);
        $userFrom = User::factory()->create(['balance' => 200]);
        $userBetween = User::factory()->create(['balance' => 300]);
        $userTo = User::factory()->create(['balance' => 400]);
        $anotherUserMax = User::factory()->create(['balance' => 500]);
        $data = [
            'balances' => [$userFrom->balance, $userTo->balance],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$userFrom->id}\"");
        $response->assertSeeHtml("data-balance=\"{$userFrom->balance}\"");
        $response->assertSeeHtml("data-id=\"{$userBetween->id}\"");
        $response->assertSeeHtml("data-balance=\"{$userBetween->balance}\"");
        $response->assertSeeHtml("data-id=\"{$userTo->id}\"");
        $response->assertSeeHtml("data-balance=\"{$userTo->balance}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMin->id}\"");
        $response->assertDontSeeHtml("data-balance=\"{$anotherUserMin->balance}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMax->id}\"");
        $response->assertDontSeeHtml("data-balance=\"{$anotherUserMax->balance}\"");
    }

    public function test_a_user_index_with_invalid_types_of_balances_cannot_be_viewed(): void
    {
        $data = [
            'balances' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherUserMin = User::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $userFrom = User::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $userBetween = User::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $userTo = User::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherUserMax = User::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $userFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $userTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$userFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$userFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$userBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$userBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$userTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$userTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherUserMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherUserMax->created_at}\"");
    }

    public function test_a_user_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherUserMin = User::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $userFrom = User::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $userBetween = User::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $userTo = User::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherUserMax = User::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $userFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $userTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$userFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$userFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$userBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$userBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$userTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$userTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherUserMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherUserMax->updated_at}\"");
    }

    public function test_a_user_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_user_index_with_email_verified_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherUserMin = User::factory()->create(['email_verified_at' => '2025-01-01 12:00:00']);
        $userFrom = User::factory()->create(['email_verified_at' => '2025-02-01 12:00:00']);
        $userBetween = User::factory()->create(['email_verified_at' => '2025-03-01 12:00:00']);
        $userTo = User::factory()->create(['email_verified_at' => '2025-04-01 12:00:00']);
        $anotherUserMax = User::factory()->create(['email_verified_at' => '2025-05-01 12:00:00']);
        $dateFrom = date('Y-m-d', $userFrom->email_verified_at->timestamp);
        $dateTo = date('Y-m-d', $userTo->email_verified_at->timestamp);
        $data = [
            'email_verified_at' => [$dateFrom, $dateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('user.index');
        $response->assertSeeText('Пользователи');
        $response->assertSeeHtml("data-id=\"{$userFrom->id}\"");
        $response->assertSeeHtml("data-email_verified_at=\"{$userFrom->email_verified_at}\"");
        $response->assertSeeHtml("data-id=\"{$userBetween->id}\"");
        $response->assertSeeHtml("data-email_verified_at=\"{$userBetween->email_verified_at}\"");
        $response->assertSeeHtml("data-id=\"{$userTo->id}\"");
        $response->assertSeeHtml("data-email_verified_at=\"{$userTo->email_verified_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMin->id}\"");
        $response->assertDontSeeHtml("data-email_verified_at=\"{$anotherUserMin->email_verified_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherUserMax->id}\"");
        $response->assertDontSeeHtml("data-email_verified_at=\"{$anotherUserMax->email_verified_at}\"");
    }

    public function test_a_user_index_with_invalid_types_of_email_verified_at_cannot_be_viewed(): void
    {
        $data = [
            'email_verified_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
