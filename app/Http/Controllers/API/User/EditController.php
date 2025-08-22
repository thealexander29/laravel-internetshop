<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserEditResource;
use Illuminate\Http\JsonResponse;

class EditController extends Controller
{

    public function __invoke(): JsonResponse|UserEditResource
    {
        return new UserEditResource(auth()->user());
    }
}
