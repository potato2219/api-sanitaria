<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EnsureUserHasRole
{
    /**
     * Restringe el acceso únicamente a usuarios que posean alguno de los roles permitidos.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        try {
            $user = $request->user();

            if (! $user) {
                return ApiResponse::error('No autorizado. Usuario no autenticado.', 401);
            }

            if (! in_array($user->rol->value, $roles, true)) {
                return ApiResponse::error(
                    'Acceso denegado. No tienes permisos suficientes para realizar esta acción.',
                    403,
                );
            }

            return $next($request);
        } catch (Throwable $e) {
            return ApiResponse::error(
                'Error al verificar los permisos del usuario.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }
}
