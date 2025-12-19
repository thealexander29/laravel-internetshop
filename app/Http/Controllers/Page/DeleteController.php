<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\Page\PageService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Page $page): RedirectResponse
    {
        $pageService = new PageService($page);
        $pageService->deletePage();
        return redirect()->route('page.index');
    }
}
