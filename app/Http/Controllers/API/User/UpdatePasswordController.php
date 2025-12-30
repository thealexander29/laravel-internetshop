<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\User\UpdatePasswordRequest;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;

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
