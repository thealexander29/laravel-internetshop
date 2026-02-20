<?php

namespace App\Http\Controllers\API\Auth\Verification;

use App\Http\Controllers\API\BaseController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\Log;

class VerifyController extends BaseController
{
    public function __invoke(EmailVerificationRequest $request): JsonResponse
    {
        try {
            $request->fulfill();
            return $this->sendSuccessResponse(message: 'Верификация успешно пройдена.');
        } catch (InvalidSignatureException $exception) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_FORBIDDEN,
                'Неверные параметры верификации.'
            );
        } catch (\Exception $exception) {
            Log::error('Ошибка при верификации: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось выполнить верификацию.'
            );
        }
    }
}
