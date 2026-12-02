<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Construye una respuesta JSON unificada de éxito.
     */
    public static function success(
        mixed $data = null,
        string $message = 'Operación realizada correctamente.',
        int $status = 200,
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Construye una respuesta JSON unificada de error.
     */
    public static function error(
        string $message = 'Ha ocurrido un error inesperado.',
        int $status = 500,
        mixed $data = null,
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}
