<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'rol' => $this->rol?->value,
            'dni' => $this->dni,
            'fecha_nacimiento' => $this->fecha_nacimiento?->format('Y-m-d'),
            'telefono' => $this->telefono,
            'datos_biometricos' => [
                'peso' => $this->peso,
                'altura' => $this->altura,
                'alergias' => $this->alergias,
            ],
            'historial_medico' => MedicalHistoryResource::collection($this->whenLoaded('medicalHistories')),
        ];
    }
}
