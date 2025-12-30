<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\User\UpdateRequest;
use App\Http\Resources\User\UserResource;
use App\Services\User\AuthService;
use App\Services\User\UserDataService;
use Illuminate\Http\JsonResponse;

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
