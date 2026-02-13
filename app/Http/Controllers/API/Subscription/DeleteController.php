<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\JsonResponse;

class DeleteController extends BaseController
{
    public function __invoke(string $code): JsonResponse
    {
        $subscriptionService = new SubscriptionService(code: $code);
        if (empty($subscriptionService->getSubscription())) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Неверный код',
                'code'
            );
        }
        if ($subscriptionService->deleteSubscription() === false) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Не удалось выполнить отписку',
                'code'
            );
        }
        return $this->sendSuccessResponse();
    }
}
