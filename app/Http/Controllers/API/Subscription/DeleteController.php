<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;

class DeleteController extends BaseController
{
    public function __invoke(string $code): JsonResponse
    {
        $subscription = Subscription::query()->where('code', $code)->first();
        if (empty($subscription)) {
            return $this->sendErrorResponse(
                status: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                message: 'Неверный код'
            );
        }
        if ($subscription->delete() === false) {
            return $this->sendErrorResponse(
                status: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                message: 'Не удалось выполнить отписку'
            );
        }
        return $this->sendSuccessResponse();
    }
}
