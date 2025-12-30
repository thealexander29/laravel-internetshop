<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class RegisterController extends BaseController
{
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $authService = new AuthService(new UserDataService($data), true);
            $authService->registerUser();
            return $this->sendSuccessResponse(
                self::HTTP_STATUS_CREATED,
                data: $authService->makeTokenData()
            );
        } catch (ValidationException $exception) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Не заполнены обязательные поля',
                errors: $exception->errors()
            );
        } catch (\Exception $exception) {
            Log::error('Ошибка при регистрации: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выполнить регистрацию'
            );
        }
    }
}
