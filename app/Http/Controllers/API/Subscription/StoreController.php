<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Subscription\SubscribeRequest;
use App\Http\Resources\Subscription\SubscriptionResource;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\JsonResponse;

class StoreController extends BaseController
{
    public function __invoke(SubscribeRequest $request): SubscriptionResource|JsonResponse
    {
        $data = $request->validated();
        $subscriptionService = new SubscriptionService();
        $subscription = $subscriptionService->storeSubscription($data);
        return $subscription ? new SubscriptionResource($subscription) : $this->sendErrorResponse(
            self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            'Не удалось выполнить подписку',
            'email'
        );
    }
}
