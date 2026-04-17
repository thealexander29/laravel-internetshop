<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\User\UpdatePasswordRequest;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Patch(
    path: "/api/personal/password",
    summary: "Обновить пароль авторизованного пользователя",
    tags: ["Personal"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(ref: "#/components/schemas/UserUpdatePasswordRequest")
    ),
    responses: [
        new OA\Response(
            response: self::HTTP_STATUS_OK,
            description: self::MESSAGE_PHRASES[self::HTTP_STATUS_OK],
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "response_code", type: "integer", example: self::HTTP_STATUS_OK),
                    new OA\Property(property: "status", type: "string", example: self::STATUS_SUCCESS_PHRASE),
                    new OA\Property(property: "message", type: "string", example: "OK")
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
                            new OA\Property(
                                property: "password",
                                type: "string",
                                example: "The password field is required."
                            ),
                        ],
                        type: "object"
                    )
                ]
            )
        )
    ]
)]
class UpdatePasswordController extends BaseController
{
    public function __invoke(UpdatePasswordRequest $request): JsonResponse
    {
        $data = $request->validated();
        $authService = new AuthService(new UserDataService($data));
        if ($authService->isValidPassword($data) === false) {
            return $this->sendErrorResponse(
                self::HTTP_STATUS_UNPROCESSABLE_ENTITY,
                'Неверный пароль',
                'old_password'
            );
        }
        $authService->updateUserPassword();
        return $this->sendSuccessResponse();
    }
}
