<?php

namespace App\Http\Controllers\API\Auth\Verification;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: "/api/email/verification-notification",
    summary: "Отправить письмо для верификации",
    tags: ["Auth Verification"],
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
                        example: "Письмо для верификации успешно отправлено."
                    ),
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNAUTHORIZED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNAUTHORIZED]
        )
    ]
)]
class SendController extends BaseController
{
    public function __invoke(Request $request): JsonResponse
    {
        try {
            $request->user()->sendEmailVerificationNotification();
            return $this->sendSuccessResponse(message: 'Письмо для верификации успешно отправлено.');
        } catch (\Exception $exception) {
            Log::error('Ошибка при отправке письма для верификации: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось отправить письмо для верификации.'
            );
        }
    }
}
