<?php

namespace App\Http\Controllers\API\User;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ShowController extends Controller
{

    public function __invoke(): View
    {
        dd(auth()->user()->id);
    }
}
