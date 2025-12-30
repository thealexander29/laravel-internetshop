<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\User\UserService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        $userService = new UserService($user);
        $userService->deleteUser();
        return redirect()->route('user.index');
    }
}
