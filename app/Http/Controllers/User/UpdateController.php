<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateRequest;
use App\Models\User;
use App\Services\User\UserDataService;
use App\Services\User\UserService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $data = $request->validated();
        $userService = new UserService($user, new UserDataService($data));
        $user = $userService->updateUser();
        return redirect()->route('user.show', compact('user'));
    }
}
