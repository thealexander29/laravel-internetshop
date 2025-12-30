<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Subscription\SubscribeRequest;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;

class StoreNewsController extends BaseController
{
    public function __invoke(SubscribeRequest $request): JsonResponse
    {
        $data = $request->validated();
        Subscription::storeNews($data);
        return $this->sendSuccessResponse();
    }
}
