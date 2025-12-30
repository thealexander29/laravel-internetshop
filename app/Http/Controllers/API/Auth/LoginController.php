<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LoginController extends BaseController
{
    public function __invoke(LoginRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            if (Auth::attempt($data) === false) {
                return $this->sendErrorResponse(
                    self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                    'Неверный email или пароль',
                    'password'
                );
            }
            $authService = new AuthService(new UserDataService($data));
            return $this->sendSuccessResponse(
                data: $authService->makeTokenData()
            );
        } catch (ValidationException $exception) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Не заполнены обязательные поля',
                errors: $exception->errors()
            );
        } catch (\Exception $exception) {
            Log::error('Ошибка при авторизации: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выполнить авторизацию'
            );
        }
    }
}
