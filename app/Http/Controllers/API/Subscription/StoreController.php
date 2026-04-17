<?php

namespace App\Http\Controllers\API\Subscription;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Subscription\SubscribeRequest;
use App\Http\Resources\Subscription\SubscriptionResource;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/subscriptions",
    summary: "Оформить подписку",
    tags: ["Subscription"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/SubscriptionSubscribeRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_CREATED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_CREATED],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "data",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/SubscriptionResource")
                    )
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
                            new OA\Property(property: "email", type: "string", example: "The email field is required."),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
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
