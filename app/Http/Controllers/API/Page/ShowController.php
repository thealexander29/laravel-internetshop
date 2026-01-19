<?php

namespace App\Http\Controllers\API\Page;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Page\PageResource;
use App\Services\Page\PageService;
use Illuminate\Http\JsonResponse;

class ShowController extends BaseController
{
    public function __invoke(string $code): PageResource|JsonResponse
    {
        $pageService = new PageService();
        $page = $pageService->getPageByCode($code);
        return $page ? new PageResource($page) : $this->sendSuccessResponse();
    }
}
