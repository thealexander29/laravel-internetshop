<?php

namespace App\Http\Controllers\API\Auth\Verification;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\JsonResponse;

class NoticeController extends BaseController
{
    public function __invoke(): JsonResponse
    {
        return $this->sendErrorResponse(self::HTTP_STATUS_NOT_FOUND);
    }
}
