<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Subscription\SubscribeRequest;
use App\Http\Resources\Subscription\SubscriptionResource;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;

class StoreController extends BaseController
{
    public function __invoke(SubscribeRequest $request): SubscriptionResource|JsonResponse
    {
        $data = $request->validated();
        $subscription = Subscription::storeSubscription($data);
        return $subscription ? new SubscriptionResource($subscription) : $this->sendSuccessResponse();
    }
}
