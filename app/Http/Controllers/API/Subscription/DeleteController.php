<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Delete(
    path: "/api/subscriptions/{code}",
    summary: "Отменить подписку",
    tags: ["Subscription"],
    parameters: [
        new OA\Parameter(
            name: "code",
            description: "Код подписки",
            in: "path",
            required: true,
            schema: new OA\Schema(type: "string")
        )
    ],
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "OK"),
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNPROCESSABLE_ENTITY],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "message", type: "string", example: "Error message"),
                    new OA\Property(
                        property: "errors",
                        properties: [
                            new OA\Property(
                                property: "code",
                                type: "string",
                                example: "Неверный код."
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class DeleteController extends BaseController
{
    public function __invoke(string $code): JsonResponse
    {
        $subscriptionService = new SubscriptionService(code: $code);
        if (empty($subscriptionService->getSubscription())) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Неверный код.',
                'code'
            );
        }
        if ($subscriptionService->deleteSubscription() === false) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Не удалось выполнить отписку.',
                'code'
            );
        }
        return $this->sendSuccessResponse();
    }
}
