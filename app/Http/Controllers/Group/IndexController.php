<?php

namespace App\Http\Controllers\Group;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $groups = Group::all();
        return view('group.index', compact('groups'));
    }
}
