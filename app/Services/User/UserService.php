<?php

namespace App\Services\User;

use App\Models\Subscription;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Services\BaseService;
use App\Services\SubscriptionType\SubscriptionTypeService;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserService extends BaseService implements UserServiceInterface
{
    private ?User $user = null;
    private UserDataService $userDataService;

    public function __construct(?User $user = null, ?UserDataService $userDataService = null)
    {
        if ($user) {
            $this->initFromUser($user, $userDataService);
            return;
        }
        if ($userDataService === null) {
            $userDataService = new UserDataService();
        }
        $this->initFromUserDataService($userDataService);
    }

    private function initFromUser(User $user, ?UserDataService $userDataService = null): void
    {
        if ($userDataService) {
            $this->setDefaultData($user, $userDataService);
        } else {
            $userDataService = new UserDataService($this->getDataFromUser($user));
        }
        $this->initFromUserDataService($userDataService);
        $this->setUser($user);
    }

    private function setDefaultData(User $user, UserDataService $userDataService): void
    {
        if ($userDataService->getPassword() === null && $user->password) {
            $userDataService->setPassword($user->password);
        }
    }

    private function getDataFromUser(User $user): array
    {
        return [
            'name'       => $user->name,
            'surname'    => $user->surname,
            'patronymic' => $user->patronymic,
            'email'      => $user->email,
            'age'        => $user->age,
            'gender'     => $user->gender,
            'address'    => $user->address,
            'password'   => $user->password,
            'role'       => $user->role,
            'balance'    => $user->balance,
        ];
    }

    private function initFromUserDataService(UserDataService $userDataService): void
    {
        $this->setUserDataService($userDataService);
    }

    private function setUserDataService(UserDataService $userDataService): void
    {
        $this->userDataService = $userDataService;
    }

    protected function getUser(): ?User
    {
        return $this->user;
    }

    protected function setUser(User $user): void
    {
        $this->user = $user;
    }

    protected function getUserDataService(): UserDataService
    {
        return $this->userDataService;
    }

    private function getUserFormData(): array
    {
        $userDataService = $this->getUserDataService();
        $data = [
            'name'       => $userDataService->getName(),
            'surname'    => $userDataService->getSurname(),
            'patronymic' => $userDataService->getPatronymic(),
            'email'      => $userDataService->getEmail(),
            'age'        => $userDataService->getAge() ?? 0,
            'gender'     => $userDataService->getGender() ?? 0,
            'address'    => $userDataService->getAddress(),
            'password'   => $userDataService->getPassword(),
        ];
        $userPolicy = new UserPolicy();
        if ($userPolicy->canSetRole(auth()->user())) {
            $data['role'] = $userDataService->getRole() ?? $this->getDefaultRole();
        }
        if ($userPolicy->canSetBalance(auth()->user())) {
            $data['balance'] = $userDataService->getBalance() ?? 0;
        }
        return $data;
    }

    private function getDefaultRole(): string
    {
        return User::getDefaultRole();
    }

    public function storeUser(): User|false
    {
        try {
            DB::beginTransaction();
            $user = User::query()->create($this->getUserFormData());
            if (empty($user)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setUser($user);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $user;
    }

    public function updateUser(): User|false
    {
        $user = $this->getUser();
        try {
            DB::beginTransaction();
            if ($user->update($this->getUserFormData()) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $user->fresh();
    }

    public function deleteUser(): bool
    {
        $user = $this->getUser();
        try {
            DB::beginTransaction();
            if ($user->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public function getUserSubscriptions(): Collection
    {
        $userSubscriptions = [];
        $subscriptions = Subscription::query()->where([
            ['email', $this->getUser()?->email],
        ])->get();
        $subscriptionTypeService = new SubscriptionTypeService();
        foreach ($subscriptions as $subscription) {
            $subscriptionType = $subscriptionTypeService->getSubscriptionTypeBySubscription($subscription);
            $subscriptionTypeCode = $subscriptionType?->code;
            if (empty($subscriptionTypeCode)) {
                continue;
            }
            $userSubscriptions[$subscriptionTypeCode] = $subscription->code;
        }
        return collect($userSubscriptions);
    }

    public function getSubscriptionTypes(): Collection
    {
        $subscriptionTypeService = new SubscriptionTypeService();
        $subscriptionTypes = [];
        foreach ($subscriptionTypeService->getSubscriptionTypes() as $subscriptionType) {
            $subscriptionTypes[$subscriptionType->code] = $subscriptionType->title;
        }
        return collect($subscriptionTypes);
    }
}
