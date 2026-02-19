<?php

namespace App\Services\User;

use App\Jobs\User\RegisterJob;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService extends UserService implements AuthServiceInterface
{
    private const TOKEN_TYPE = 'Bearer';

    public function __construct(?UserDataService $userDataService = null, bool $withoutAuth = false)
    {
        $user = $withoutAuth ? null : Auth::user();
        parent::__construct($user, $userDataService);
    }

    private function getUserFormStoreData(): array
    {
        $userDataService = $this->getUserDataService();
        return [
            'name'     => $userDataService->getName(),
            'email'    => $userDataService->getEmail(),
            'password' => $userDataService->getPassword(),
        ];
    }

    private function getUserFormUpdateData(): array
    {
        $userDataService = $this->getUserDataService();
        return [
            'name'       => $userDataService->getName(),
            'surname'    => $userDataService->getSurname(),
            'patronymic' => $userDataService->getPatronymic(),
            'email'      => $userDataService->getEmail(),
            'age'        => $userDataService->getAge() ?? 0,
            'gender'     => $userDataService->getGender() ?? 0,
            'address'    => $userDataService->getAddress(),
        ];
    }

    private function getUserFormUpdatePasswordData(): array
    {
        $userDataService = $this->getUserDataService();
        return [
            'password' => $userDataService->getPassword(),
        ];
    }

    public function updateUser(): User
    {
        $user = $this->getUser();
        try {
            DB::beginTransaction();
            $user->update($this->getUserFormUpdateData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $user;
        }
        return $user;
    }

    public function updateUserPassword(): User
    {
        $user = $this->getUser();
        try {
            DB::beginTransaction();
            $user->update($this->getUserFormUpdatePasswordData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $user;
        }
        return $user;
    }

    public function isValidPassword(array $data): bool
    {
        $user = $this->getUser();
        return Hash::check($data['old_password'], $user->password);
    }

    /**
     * @throws \Throwable
     */
    public function registerUser(): User
    {
        try {
            DB::beginTransaction();
            $user = User::query()->create($this->getUserFormStoreData());
            $this->setUser($user);
            event(new Registered($user));
            dispatch(new RegisterJob($user));
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        return $user;
    }

    public function makeTokenData(): array
    {
        $token = $this->createToken();
        return [
            'token'      => $token,
            'token_type' => $this->getTokenType(),
        ];
    }

    public function createToken(): ?string
    {
        $user = $this->getUser();
        return $user?->createToken('authToken')->plainTextToken;
    }

    public function getTokenType(): string
    {
        return self::TOKEN_TYPE;
    }

    public function deleteTokens(): void
    {
        $user = $this->getUser();
        $user->tokens()->delete();
    }
}
