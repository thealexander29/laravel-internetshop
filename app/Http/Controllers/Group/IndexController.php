<?php

namespace App\Http\Controllers\Group;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntityFilterRequest;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(EntityFilterRequest $request): View|RedirectResponse
    {
        $data = Group::getData($request);
        if (Group::isValidData($data) === false) {
            return redirect()->route('group.index');
        }
        $groups = Group::getByData($data);
        return view('group.index', compact('data', 'groups'));
    }
}
