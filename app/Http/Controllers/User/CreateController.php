<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $this->authorize('create', User::class);
        return view('user.create');
    }
}
