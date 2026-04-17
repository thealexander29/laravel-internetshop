<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/auth/register",
    summary: "Зарегистрироваться",
    tags: ["Auth"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/AuthRegisterRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_CREATED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_CREATED],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_CREATED),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "Created"),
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
                                property: "name",
                                type: "string",
                                example: "The name field is required."
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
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
        } catch (\Exception $exception) {
            Log::error('Ошибка при регистрации: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выполнить регистрацию'
            );
        }
    }
}
