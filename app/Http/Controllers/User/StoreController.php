<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreRequest;
use App\Models\User;
use App\Services\User\UserDataService;
use App\Services\User\UserService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);
        $data = $request->validated();
        $userService = new UserService(userDataService: new UserDataService($data));
        $userService->storeUser();
        return redirect()->route('user.index');
    }
}
