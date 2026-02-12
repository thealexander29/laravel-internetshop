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
                status: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                message: 'Неверный код'
            );
        }
        if ($subscriptionService->deleteSubscription() === false) {
            return $this->sendErrorResponse(
                status: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                message: 'Не удалось выполнить отписку'
            );
        }
        return $this->sendSuccessResponse();
    }
}
