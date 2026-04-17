<?php

namespace App\Http\Controllers\API\Auth\Password;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\Password\UpdateRequest;
use App\Services\User\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/auth/reset-password",
    summary: "Сбросить пароль",
    tags: ["Auth Password"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/AuthPasswordUpdateRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "Пароль успешно сброшен.")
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
                            new OA\Property(property: "token", type: "string", example: "The token field is required."),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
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
