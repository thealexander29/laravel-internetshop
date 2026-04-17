<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\User\UpdateRequest;
use App\Http\Resources\User\UserResource;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Patch(
    path: "/api/personal",
    summary: "Обновить данные авторизованного пользователя",
    tags: ["Personal"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/UserUpdateRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "data",
                        type: "array",
                        items: new OA\Items(ref: "#/components/schemas/UserResource")
                    )
                ]
            )
        ),
        new OA\Response(
            response: self::HTTP_STATUS_UNAUTHORIZED,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_UNAUTHORIZED]
        ),
        new OA\Response(
            response: self::HTTP_STATUS_FORBIDDEN,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_FORBIDDEN]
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
                            new OA\Property(property: "name", type: "string", example: "The name field is required."),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class UpdateController extends BaseController
{
    public function __invoke(UpdateRequest $request): JsonResponse|UserResource
    {
        $data = $request->validated();
        $authService = new AuthService(new UserDataService($data));
        $user = $authService->updateUser();
        return new UserResource($user);
    }
}
