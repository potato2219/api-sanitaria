<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AuthController extends Controller
{
    /**
     * Registra un nuevo usuario en el sistema y genera su token de acceso.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['rol'] = $data['rol'] ?? UserRole::Paciente->value;

            $user = User::create($data);
            $token = $user->createApiToken('register-token');

            return $this->successResponse(
                [
                    'user' => new UserResource($user),
                    'token' => $token,
                ],
                'Usuario registrado correctamente.',
                201,
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudo completar el registro.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Autentica al usuario por credenciales y devuelve un token único de acceso.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $credentials = $request->validated();
            $user = User::where('email', $credentials['email'])->first();

            if (! $user || ! Hash::check($credentials['password'], $user->password)) {
                return $this->errorResponse('Credenciales inválidas.', 401);
            }

            $token = $user->createApiToken('login-token');

            return $this->successResponse(
                [
                    'user' => new UserResource($user),
                    'token' => $token,
                ],
                'Inicio de sesión exitoso.',
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudo iniciar sesión.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Revoca el token actual del usuario autenticado.
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $apiToken = $request->attributes->get('api_token');

            if ($apiToken instanceof ApiToken) {
                $apiToken->delete();
            }

            return $this->successResponse(null, 'Sesión de API cerrada correctamente.');
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudo cerrar la sesión de API.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }
}
