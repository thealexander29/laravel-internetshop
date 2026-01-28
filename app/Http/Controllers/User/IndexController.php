<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\FilterRequest;
use App\Models\User;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $this->authorize('viewAny', User::class);
        $data = User::getData($request);
        $users = User::getByData($data, true);
        return view('user.index', compact('data', 'users'));
    }
}
