<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\StoreRequest;
use App\Services\Page\PageDataService;
use App\Services\Page\PageService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $pageService = new PageService(pageDataService: new PageDataService($data));
        $pageService->storePage();
        return redirect()->route('page.index');
    }
}
