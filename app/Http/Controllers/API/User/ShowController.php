<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;

class ShowController extends Controller
{

    public function __invoke(): JsonResponse|UserResource
    {
        if (empty(auth()->user())) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }
        return new UserResource(auth()->user());
    }
}
