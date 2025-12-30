<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;

class ShowController extends BaseController
{
    public function __invoke(): JsonResponse|UserResource
    {
        return new UserResource(auth()->user());
    }
}
