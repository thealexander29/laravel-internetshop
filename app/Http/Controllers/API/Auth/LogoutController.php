<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Services\User\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogoutController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            if ($request->user()) {
                $authService = new AuthService();
                $authService->deleteTokens();
                return $this->sendSuccessResponse();
            }
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNAUTHORIZED,
                'Пользователь не авторизован'
            );
        } catch (\Exception $e) {
            Log::error('Ошибка выхода из авторизации: ' . $e->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выйти из авторизации'
            );
        }
    }
}
