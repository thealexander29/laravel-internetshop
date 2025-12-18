<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;

class DeleteController extends Controller
{
    public function __invoke(string $code): JsonResponse
    {
        $subscription = Subscription::query()->where('code', $code)->first();
        if (empty($subscription)) {
            return $this->sendErrorResponse('Неверный код');
        }
        return $subscription->delete()
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse('Не удалось выполнить отписку');
    }

    private function sendErrorResponse(string $message = ''): JsonResponse
    {
        return response()->json([
            'response_code' => 422,
            'status'        => 'error',
            'message'       => $message ?: 'Не удалось выполнить операцию',
            'errors'        => [
                'code' => [$message ?: 'Не удалось выполнить операцию'],
            ],
        ], 422);
    }

    private function sendSuccessResponse(): JsonResponse
    {
        return response()->json([
            'response_code' => 200,
            'status'        => 'success',
        ]);
    }
}
