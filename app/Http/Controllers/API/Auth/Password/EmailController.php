<?php

namespace App\Http\Controllers\API\Auth\Password;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Auth\Password\ForgotRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class EmailController extends BaseController
{
    public function __invoke(ForgotRequest $request): JsonResponse
    {
        try {
            $request->validated();
            if (Password::sendResetLink($request->only('email'))) {
                return $this->sendSuccessResponse(message: 'Письмо для сброса пароля успешно отправлено');
            }
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Неверный Email.'
            );
        } catch (\Exception $exception) {
            Log::error('Ошибка при отправке письма для сброса пароля: ' . $exception->getMessage());
            return $this->sendErrorResponse(
                self::HTTP_STATUS_INTERNAL_SERVER_ERROR,
                'Не удалось отправить письмо для сброса пароля.'
            );
        }
    }
}
