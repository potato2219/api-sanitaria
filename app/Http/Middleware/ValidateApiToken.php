<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ValidateApiToken
{
    /**
     * Valida que la petición incluya un token de acceso válido (en cabecera o parámetro) sin sesiones.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $plainTextToken = $this->extractToken($request);

            if ($plainTextToken === '') {
                return ApiResponse::error('No autorizado. Token de acceso no proporcionado.', 401);
            }

            $apiToken = ApiToken::findValidToken($plainTextToken);

            if (! $apiToken) {
                return ApiResponse::error('No autorizado. Token inválido o expirado.', 401);
            }

            $apiToken->forceFill(['last_used_at' => now()])->saveQuietly();

            $request->setUserResolver(fn () => $apiToken->user);
            $request->attributes->set('api_token', $apiToken);
            Auth::setUser($apiToken->user);

            return $next($request);
        } catch (Throwable $e) {
            return ApiResponse::error(
                'Error al validar el token de acceso.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Extrae el token desde cabeceras (Bearer / X-API-TOKEN / Authorization) o parámetros (token / api_token).
     */
    private function extractToken(Request $request): string
    {
        $bearer = $request->bearerToken();

        if (is_string($bearer) && $bearer !== '') {
            return trim($bearer);
        }

        $headerToken = $request->header('X-API-TOKEN') ?? $request->header('Authorization');

        if (is_string($headerToken) && trim($headerToken) !== '') {
            return trim($headerToken);
        }

        $paramToken = $request->query('token')
            ?? $request->query('api_token')
            ?? $request->input('token')
            ?? $request->input('api_token');

        return is_string($paramToken) ? trim($paramToken) : '';
    }
}
