<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/auth/login",
    summary: "Авторизоваться",
    tags: ["Auth"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/AuthLoginRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "OK"),
                    new OA\Property(property: "token", type: "string", example: "auth_token_value"),
                    new OA\Property(property: "token_type", type: "string", example: "Bearer"),
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNPROCESSABLE_ENTITY],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "message", type: "string", example: "Error message"),
                    new OA\Property(
                        property: "errors",
                        properties: [
                            new OA\Property(
                                property: "email",
                                type: "string",
                                example: "The email field is required."
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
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
                    'email'
                );
            }
            $authService = new AuthService(new UserDataService($data));
            return $this->sendSuccessResponse(
                data: $authService->makeTokenData()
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
