<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\UpdateRequest;
use App\Models\Page;
use App\Services\Page\PageDataService;
use App\Services\Page\PageService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $pageService = new PageService($page, new PageDataService($data));
        $page = $pageService->updatePage();
        return redirect()->route('page.show', compact('page'));
    }
}
