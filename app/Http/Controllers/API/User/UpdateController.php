<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\User\UpdateRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request): JsonResponse|UserResource
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            $data['password'] = auth()->user()->password;
        } elseif (Hash::check($data['old_password'], auth()->user()->password) === false) {
            return response()->json([
                'errors' => [
                    'old_password' => ['Неверный пароль'],
                ],
                'message' => 'Неверный пароль',
            ], 422);
        }
        unset($data['old_password']);
        auth()->user()->update($data);
        return new UserResource(auth()->user());
    }
}
