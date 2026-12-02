<?php

namespace App\Http\Controllers;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Devuelve una respuesta JSON unificada de éxito.
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Operación realizada correctamente.',
        int $status = 200,
    ): JsonResponse {
        return ApiResponse::success($data, $message, $status);
    }

    /**
     * Devuelve una respuesta JSON unificada de error.
     */
    protected function errorResponse(
        string $message = 'Ha ocurrido un error inesperado.',
        int $status = 500,
        mixed $data = null,
    ): JsonResponse {
        return ApiResponse::error($message, $status, $data);
    }
}
