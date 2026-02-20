<?php

namespace App\Http\Controllers\API\Auth\Verification;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
