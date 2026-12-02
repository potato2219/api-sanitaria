<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Paciente\UpdateBiometricsRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PacienteController extends Controller
{
    /**
     * Consulta los datos médicos, biométricos y el historial del usuario autenticado.
     */
    public function show(Request $request): JsonResponse
    {
        try {
            $user = $request->user()->load('medicalHistories.medico');

            return $this->successResponse(
                new UserResource($user),
                'Datos médicos e historial consultados correctamente.',
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudieron consultar los datos médicos.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Actualiza el peso y/o la altura del usuario autenticado.
     */
    public function updateBiometrics(UpdateBiometricsRequest $request): JsonResponse
    {
        try {
            $user = $request->user();
            $user->update($request->safe()->only(['peso', 'altura']));

            return $this->successResponse(
                new UserResource($user->fresh()),
                'Datos biométricos actualizados correctamente.',
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudieron actualizar los datos biométricos.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }
}
