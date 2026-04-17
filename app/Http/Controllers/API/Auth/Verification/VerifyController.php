<?php

namespace App\Http\Controllers\API\Auth\Verification;

use App\Http\Controllers\API\BaseController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/email/verify/{id}/{hash}",
    summary: "Пройти верификацию",
    tags: ["Auth Verification"],
    parameters: [
        new OA\Parameter(
            name: "id",
            description: "ID пользователя",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "integer")
        ),
        new OA\Parameter(
            name: "hash",
            description: "Хэш",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "string")
        ),
        new OA\Parameter(
            name: "expires",
            description: "Штамп истечения хэша",
            in: "query",
            required: true,
            schema: new OA\Schema(type: "integer")
        ),
        new OA\Parameter(
            name: "signature",
            description: "Сигнатура",
            in: "query",
            required: true,
            schema: new OA\Schema(type: "string")
        )
    ],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "Верификация успешно пройдена."),
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNAUTHORIZED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNAUTHORIZED]
        ),
        new OA\Response(
            response: self::HTTP_STATUS_FORBIDDEN,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_FORBIDDEN]
        )
    ]
)]
class VerifyController extends BaseController
{
    public function __invoke(EmailVerificationRequest $request): JsonResponse
    {
        try {
            $request->fulfill();
            return $this->sendSuccessResponse(message: 'Верификация успешно пройдена.');
        } catch (\Exception $exception) {
            Log::error('Ошибка при верификации: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выполнить верификацию.'
            );
        }
    }
}
