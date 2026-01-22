<?php

namespace App\Http\Controllers\Group;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Group;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Group::getData($request);
        $groups = Group::getByData($data);
        return view('group.index', compact('data', 'groups'));
    }
}
