<?php

namespace App\Http\Controllers\API\Auth\Password;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\Password\UpdateRequest;
use App\Services\User\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class UpdateController extends BaseController
{
    public function __invoke(UpdateRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $authService = new AuthService(withoutAuth: true);
            if ($authService->resetPassword($data)) {
                return $this->sendSuccessResponse(message: 'Пароль успешно сброшен.');
            }
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Не удалось сбросить пароль.',
                'password'
            );
        } catch (\Exception $exception) {
            Log::error('Ошибка при сбросе пароля: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось сбросить пароль.',
                'password'
            );
        }
    }
}
