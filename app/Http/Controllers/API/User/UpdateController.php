<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\User\UpdateRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request): JsonResponse|UserResource
    {
        $data = $request->validated();
        auth()->user()->update($data);
        return new UserResource(auth()->user());
    }
}
