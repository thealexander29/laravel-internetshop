<?php

namespace App\Http\Controllers\Group;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Services\Group\GroupService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Group $group): RedirectResponse
    {
        $groupService = new GroupService($group);
        $groupService->deleteGroup();
        return redirect()->route('group.index');
    }
}
