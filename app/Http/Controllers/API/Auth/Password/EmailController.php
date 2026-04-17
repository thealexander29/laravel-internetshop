<?php

namespace App\Http\Controllers\API\Auth\Password;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\Password\ForgotRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/auth/forgot-password",
    summary: "Отправить письмо для сброса пароля",
    tags: ["Auth Password"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/AuthPasswordForgotRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(
                        property: "message",
                        type: "string",
                        example: "Письмо для сброса пароля успешно отправлено."
                    ),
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
class EmailController extends BaseController
{
    public function __invoke(ForgotRequest $request): JsonResponse
    {
        try {
            $request->validated();
            if (Password::sendResetLink($request->only('email'))) {
                return $this->sendSuccessResponse(message: 'Письмо для сброса пароля успешно отправлено.');
            }
        } catch (\Exception $exception) {
            Log::error('Ошибка при отправке письма для сброса пароля: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось отправить письмо для сброса пароля.'
            );
        }
    }
}
