<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\FilterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $this->authorize('viewAny', User::class);
        $data = User::getData($request);
        if (User::isValidData($data) === false) {
            return redirect()->route('user.index');
        }
        $users = User::getByData($data, true);
        return view('user.index', compact('data', 'users'));
    }
}
