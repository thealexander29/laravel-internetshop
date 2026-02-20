<?php

namespace App\Http\Controllers\API\Auth\Password;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\JsonResponse;

class ResetController extends BaseController
{
    public function __invoke(string $token): JsonResponse
    {
        return $this->sendErrorResponse(self::HTTP_STATUS_METHOD_NOT_ALLOWED);
    }
}
