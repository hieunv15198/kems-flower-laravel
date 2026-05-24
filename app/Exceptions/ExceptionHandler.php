<?php

namespace App\Exceptions;

use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class ExceptionHandler
{
    public static function render(Throwable $throwable, Request $request): ?Response
    {
        if (! $request->expectsJson()) {
            return null;
        }

        return match (true) {
            $throwable instanceof ValidationException => ApiResponse::error(
                'Dữ liệu không hợp lệ.',
                422,
                $throwable->errors()
            ),
            $throwable instanceof ModelNotFoundException => ApiResponse::error(
                'Không tìm thấy dữ liệu yêu cầu.',
                404
            ),
            $throwable instanceof AuthorizationException => ApiResponse::error(
                'Bạn không có quyền thực hiện hành động này.',
                403
            ),
            default => ApiResponse::error(
                config('app.debug')
                    ? $throwable->getMessage()
                    : 'Đã có lỗi hệ thống xảy ra.',
                500
            ),
        };
    }
}
