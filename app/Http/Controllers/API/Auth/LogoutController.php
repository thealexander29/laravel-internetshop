<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Services\User\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/auth/logout",
    summary: "Выйти из авторизации",
    tags: ["Auth"],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "OK")
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNAUTHORIZED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNAUTHORIZED]
        )
    ]
)]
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
        } catch (\Exception $e) {
            Log::error('Ошибка выхода из авторизации: ' . $e->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выйти из авторизации'
            );
        }
    }
}
