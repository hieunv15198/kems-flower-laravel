<?php

namespace App\Http\Controllers;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

abstract class BaseController extends Controller
{
    protected function success(
        mixed $data = null,
        string $message = 'Success',
        int $status = 200,
        array $meta = [],
        array $extra = []
    ): JsonResponse {
        return ApiResponse::success($data, $message, $status, $meta, $extra);
    }

    protected function error(
        string $message = 'Error',
        int $status = 400,
        mixed $errors = null,
        array $extra = []
    ): JsonResponse {
        return ApiResponse::error($message, $status, $errors, $extra);
    }
}
