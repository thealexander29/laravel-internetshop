<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Subscription\SubscribeRequest;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;

class StoreNewsController extends Controller
{
    public function __invoke(SubscribeRequest $request): JsonResponse
    {
        $data = $request->validated();
        Subscription::storeNews($data);
        return response()->json([
            'response_code' => 200,
            'status'        => 'success',
        ]);
    }
}
