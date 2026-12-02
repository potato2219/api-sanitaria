<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medico\StoreMedicalHistoryRequest;
use App\Http\Requests\Medico\UpdateAllergiesRequest;
use App\Http\Resources\MedicalHistoryResource;
use App\Http\Resources\UserResource;
use App\Models\MedicalHistory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Throwable;

class MedicoController extends Controller
{
    /**
     * Lista todos los pacientes registrados en el sistema.
     */
    public function index(): JsonResponse
    {
        try {
            $pacientes = User::pacientes()->orderBy('name')->get();

            return $this->successResponse(
                UserResource::collection($pacientes),
                'Listado de pacientes obtenido correctamente.',
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudo obtener el listado de pacientes.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Consulta la ficha médica completa y el historial de un paciente.
     */
    public function showPatient(User $paciente): JsonResponse
    {
        try {
            if ($error = $this->ensurePaciente($paciente)) {
                return $error;
            }

            $paciente->load('medicalHistories.medico');

            return $this->successResponse(
                new UserResource($paciente),
                'Ficha e historial del paciente obtenidos correctamente.',
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudo obtener la ficha del paciente.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Añade una nueva entrada al historial médico de un paciente.
     */
    public function storeHistory(StoreMedicalHistoryRequest $request, User $paciente): JsonResponse
    {
        try {
            if ($error = $this->ensurePaciente($paciente)) {
                return $error;
            }

            $history = MedicalHistory::create([
                ...$request->validated(),
                'paciente_id' => $paciente->id,
                'medico_id' => $request->user()->id,
            ]);

            $history->load('medico');

            return $this->successResponse(
                new MedicalHistoryResource($history),
                'Entrada añadida al historial médico correctamente.',
                201,
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudo añadir la entrada al historial médico.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Modifica las alergias registradas de un paciente.
     */
    public function updateAllergies(UpdateAllergiesRequest $request, User $paciente): JsonResponse
    {
        try {
            if ($error = $this->ensurePaciente($paciente)) {
                return $error;
            }

            $paciente->update($request->safe()->only(['alergias']));

            return $this->successResponse(
                new UserResource($paciente->fresh()),
                'Alergias del paciente actualizadas correctamente.',
            );
        } catch (Throwable $e) {
            return $this->errorResponse(
                'No se pudieron actualizar las alergias del paciente.',
                500,
                config('app.debug') ? ['error' => $e->getMessage()] : null,
            );
        }
    }

    /**
     * Verifica que el usuario objetivo tenga el rol de paciente.
     */
    private function ensurePaciente(User $user): ?JsonResponse
    {
        if (! $user->isPaciente()) {
            return $this->errorResponse('El usuario especificado no corresponde a un paciente.', 404);
        }

        return null;
    }
}
