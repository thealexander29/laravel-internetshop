<?php

namespace App\Http\Controllers\API\Page;

use App\Http\Controllers\Controller;
use App\Http\Resources\Page\PageResource;
use App\Services\Page\PageService;

class ShowController extends Controller
{
    public function __invoke(string $code): PageResource
    {
        $pageService = new PageService();
        $page = $pageService->getPageByCode($code);
        return new PageResource($page);
    }
}
