<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class BaseController extends Controller
{
    const HTTP_STATUS_OK = 200;
    const HTTP_STATUS_CREATED = 201;
    const HTTP_STATUS_NO_CONTENT = 204;
    const HTTP_STATUS_UNAUTHORIZED = 401;
    const HTTP_STATUS_FORBIDDEN = 403;
    const HTTP_STATUS_NOT_FOUND = 404;
    const HTTP_STATUS_METHOD_NOT_ALLOWED = 405;
    const HTTP_STATUS_UNPROCESSABLE_ENTITY = 422;
    const HTTP_STATUS_INTERNAL_SERVER_ERROR = 500;
    const STATUS_SUCCESS_PHRASE = 'success';
    const STATUS_ERROR_PHRASE = 'error';
    const MESSAGE_PHRASES = [
        self::HTTP_STATUS_OK                    => 'OK',
        self::HTTP_STATUS_CREATED               => 'Created',
        self::HTTP_STATUS_NO_CONTENT            => 'No Content',
        self::HTTP_STATUS_UNAUTHORIZED          => 'Unauthorized',
        self::HTTP_STATUS_FORBIDDEN             => 'Forbidden',
        self::HTTP_STATUS_NOT_FOUND             => 'Not Found',
        self::HTTP_STATUS_METHOD_NOT_ALLOWED    => 'Method Not Allowed',
        self::HTTP_STATUS_UNPROCESSABLE_ENTITY  => 'Unprocessable Entity',
        self::HTTP_STATUS_INTERNAL_SERVER_ERROR => 'Internal Server Error',
    ];

    protected function sendSuccessResponse(
        int    $status  = self::HTTP_STATUS_OK,
        string $message = '',
        array  $data    = []
    ): JsonResponse {
        return response()->json(array_merge([
            'response_code' => $status,
            'status'        => self::STATUS_SUCCESS_PHRASE,
            'message'       => $this->getMessagePhrase($status, $message),
        ], $data));
    }

    protected function sendErrorResponse(
        int    $status,
        string $message    = '',
        string $errorField = '',
        array  $errors     = [],
        array  $data       = []
    ): JsonResponse {
        if (empty($errors) && empty($errorField) === false) {
            $errors = [
                $errorField => [$this->getMessagePhrase($status, $message)],
            ];
        }
        return response()->json(array_merge([
            'response_code' => $status,
            'status'        => self::STATUS_ERROR_PHRASE,
            'message'       => $this->getMessagePhrase($status, $message),
            'errors'        => $errors,
        ], $data), $status);
    }

    protected function getMessagePhrase(int $status, ?string $message): string
    {
        if ($message) {
            return $message;
        }
        return self::MESSAGE_PHRASES[$status] ?? '';
    }
}
